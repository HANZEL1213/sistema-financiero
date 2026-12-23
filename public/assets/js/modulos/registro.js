/* ============================================================
   FORMULARIO DE REGISTRO DEL CLIENTE (enlace de un solo uso)
   ------------------------------------------------------------
   Uso en la vista:
     <div x-data="registro('TOKEN', '/registro/TOKEN/gracias')"> … </div>

   - 6 pasos. Cada paso se valida antes de avanzar.
   - El avance se guarda solo en el celular (localStorage), así si
     el cliente cierra la página continúa donde quedó.
   - Las fotos de la cédula se achican antes de guardarlas (pesan menos
     y suben más rápido).

   En el backend: cada "Siguiente" puede enviar el paso al servidor
   (guardar borrador), y "Enviar" se procesa UNA sola vez por enlace.
   ============================================================ */
document.addEventListener('alpine:init', () => {

    /* Campos obligatorios de cada paso (el paso 5 son las fotos y el 6 la aceptación) */
    const OBLIGATORIOS = {
        1: ['nombre', 'apellidos', 'cedula', 'celular'],
        2: ['fechaNacimiento', 'estadoCivil', 'provincia', 'canton', 'distrito', 'direccion', 'casaPropia', 'aniosDomicilio', 'vehiculo'],
        3: ['grado', 'profesion', 'tipoIngreso', 'lugarTrabajo'],   // salarios: opcionales (el cliente puede no saberlos)
        4: ['banco', 'trasladoSalario'],
    };

    const VACIO = {
        nombre: '', apellidos: '', cedula: '', celular: '',
        fechaNacimiento: '', estadoCivil: '', provincia: '', canton: '', distrito: '',
        direccion: '', otrasSenas: '', casaPropia: '', aniosDomicilio: '', vehiculo: '',
        grado: '', profesion: '', tipoIngreso: '', lugarTrabajo: '', actividad: '',
        direccionTrabajo: '', ingresoBruto: '', ingresoNeto: '',
        correo: '', telCasa: '', telTrabajo: '', banco: '', trasladoSalario: '',
    };

    Alpine.data('registro', (token, urlGracias) => ({
        clave: 'registro:' + token,
        empezado: false,      // false = pantalla de bienvenida
        hayGuardado: false,   // true = ya había avance en este celular
        paso: 1,
        total: 6,
        datos: { ...VACIO },
        fotos: { frente: null, reverso: null },
        acepta: false,
        errores: {},
        guardado: false,      // muestra "Guardado ✓" un momento
        enviando: false,

        init() {
            this.cargar();
            this.$watch('datos', () => this.guardar(), { deep: true });
            this.$watch('fotos', () => this.guardar(), { deep: true });
        },

        /* ---------- Guardar y recuperar el avance ---------- */
        cargar() {
            try {
                const previo = JSON.parse(localStorage.getItem(this.clave) || 'null');
                if (!previo) return;
                this.datos = { ...VACIO, ...previo.datos };
                this.fotos = { frente: null, reverso: null, ...previo.fotos };
                this.paso = previo.paso || 1;
                this.hayGuardado = true;
            } catch (e) { /* sin almacenamiento: se empieza de cero */ }
        },
        guardar() {
            if (!this.empezado) return;
            const paquete = { datos: this.datos, fotos: this.fotos, paso: this.paso };
            try {
                localStorage.setItem(this.clave, JSON.stringify(paquete));
            } catch (e) {
                // Si las fotos no caben, al menos se guardan los datos escritos
                try { localStorage.setItem(this.clave, JSON.stringify({ ...paquete, fotos: {} })); } catch (e2) {}
            }
            this.guardado = true;
            clearTimeout(this._t);
            this._t = setTimeout(() => (this.guardado = false), 1500);
        },
        empezar() {
            this.empezado = true;
            this.subir();
        },
        empezarDeNuevo() {
            try { localStorage.removeItem(this.clave); } catch (e) {}
            this.datos = { ...VACIO };
            this.fotos = { frente: null, reverso: null };
            this.paso = 1;
            this.hayGuardado = false;
            this.empezar();
        },

        /* ---------- Moverse entre pasos ---------- */
        get porcentaje() {
            return Math.round((this.paso / this.total) * 100);
        },
        siguiente() {
            if (!this.validar()) return;
            this.paso = Math.min(this.paso + 1, this.total);
            this.guardar();
            this.subir();
        },
        atras() {
            this.errores = {};
            if (this.paso === 1) { this.empezado = false; return this.subir(); }
            this.paso--;
            this.subir();
        },
        irA(numero) {
            this.errores = {};
            this.paso = numero;
            this.subir();
        },
        subir() {
            this.$nextTick(() => window.scrollTo({ top: 0, behavior: 'smooth' }));
        },

        /* ---------- Validación ---------- */
        validar() {
            const e = {};
            (OBLIGATORIOS[this.paso] || []).forEach((campo) => {
                if (String(this.datos[campo] ?? '').trim() === '') e[campo] = 'Este dato es necesario.';
            });

            if (this.paso === 1) {
                if (this.datos.cedula && this.soloNumeros(this.datos.cedula).length !== 9)
                    e.cedula = 'La cédula tiene 9 números. Ejemplo: 1-2345-6789';
                if (this.datos.celular && this.soloNumeros(this.datos.celular).length !== 8)
                    e.celular = 'El celular tiene 8 números. Ejemplo: 8888-8888';
            }
            if (this.paso === 3) {
                const bruto = Number(this.soloNumeros(this.datos.ingresoBruto));
                const neto = Number(this.soloNumeros(this.datos.ingresoNeto));
                if (bruto && neto && neto > bruto)
                    e.ingresoNeto = 'Lo que recibe (neto) no puede ser mayor al salario bruto.';
            }
            if (this.paso === 4 && this.datos.correo && !/^\S+@\S+\.\S+$/.test(this.datos.correo))
                e.correo = 'Revise el correo. Ejemplo: nombre@gmail.com';
            if (this.paso === 5) {
                if (!this.fotos.frente) e.foto_frente = 'Falta la foto del frente de la cédula.';
                if (!this.fotos.reverso) e.foto_reverso = 'Falta la foto de atrás de la cédula.';
            }
            if (this.paso === 6 && !this.acepta) e.acepta = 'Para enviar debe marcar esta casilla.';

            this.errores = e;
            if (Object.keys(e).length) {
                // Lleva al cliente al primer dato que falta
                this.$nextTick(() => {
                    const primero = this.$root.querySelector('.border-red-400');
                    primero?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
                return false;
            }
            return true;
        },

        /* ---------- Formatos automáticos ---------- */
        soloNumeros(texto) {
            return String(texto ?? '').replace(/\D/g, '');
        },
        cedula(evento) {
            const n = this.soloNumeros(evento.target.value).slice(0, 9);
            this.datos.cedula = [n.slice(0, 1), n.slice(1, 5), n.slice(5)].filter(Boolean).join('-');
            evento.target.value = this.datos.cedula;
        },
        telefono(campo, evento) {
            const n = this.soloNumeros(evento.target.value).slice(0, 8);
            this.datos[campo] = n.length > 4 ? n.slice(0, 4) + '-' + n.slice(4) : n;
            evento.target.value = this.datos[campo];
        },
        colones(campo, evento) {
            const n = this.soloNumeros(evento.target.value).slice(0, 10);
            this.datos[campo] = n ? Number(n).toLocaleString('es-CR') : '';
            evento.target.value = this.datos[campo];
        },

        /* ---------- Fotos de la cédula ---------- */
        ponerFoto(lado, evento) {
            const archivo = evento.target.files?.[0];
            evento.target.value = '';
            if (!archivo) return;
            if (!archivo.type.startsWith('image/')) {
                this.errores = { ...this.errores, ['foto_' + lado]: 'Ese archivo no es una foto. Intente de nuevo.' };
                return;
            }
            this.achicar(archivo).then((url) => {
                this.fotos[lado] = url;
                const { ['foto_' + lado]: _, ...resto } = this.errores;
                this.errores = resto;
            });
        },
        /* Reduce la foto a 1400 px de ancho como máximo (JPG) */
        achicar(archivo) {
            return new Promise((listo) => {
                const lector = new FileReader();
                lector.onload = () => {
                    const img = new Image();
                    img.onload = () => {
                        const escala = Math.min(1, 1400 / img.width);
                        const lienzo = document.createElement('canvas');
                        lienzo.width = Math.round(img.width * escala);
                        lienzo.height = Math.round(img.height * escala);
                        lienzo.getContext('2d').drawImage(img, 0, 0, lienzo.width, lienzo.height);
                        listo(lienzo.toDataURL('image/jpeg', 0.8));
                    };
                    img.onerror = () => listo(lector.result);
                    img.src = lector.result;
                };
                lector.readAsDataURL(archivo);
            });
        },

        /* ---------- Resumen y envío ---------- */
        mostrar(campo) {
            const valor = this.datos[campo];
            if (valor === '' || valor == null) return '—';
            // Fecha: 1968-05-04 → 04/05/1968
            if (/^\d{4}-\d{2}-\d{2}$/.test(valor)) return valor.split('-').reverse().join('/');
            return valor;
        },
        enviar() {
            if (this.enviando || !this.validar()) return;
            if (!navigator.onLine) return window.dispatchEvent(new Event('offline'));   // sin internet: no se envía
            this.enviando = true;   // el botón se bloquea: no se puede enviar dos veces
            // Demo: simula el envío. En el backend: POST del formulario (una sola vez).
            setTimeout(() => {
                try { localStorage.removeItem(this.clave); } catch (e) {}
                window.location.replace(urlGracias);
            }, 1200);
        },
    }));
});
