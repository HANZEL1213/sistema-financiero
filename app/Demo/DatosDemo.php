<?php

namespace App\Demo;

/**
 * ============================================================
 *  DATOS DE EJEMPLO (solo para el frontend)
 * ============================================================
 *  Todas las vistas leen sus datos desde aquí, a través de las
 *  rutas (routes/web.php). Cuando se haga el backend, solo hay
 *  que cambiar la ruta o el controlador para que mande los datos
 *  reales de la base de datos con la misma forma; las vistas no
 *  se tocan.
 */
class DatosDemo
{
    /* ---------- Usuario con sesión iniciada ---------- */
    public static function usuario(): array
    {
        return [
            'nombre' => 'Carlos Rodríguez',
            'correo' => 'admin@si.cr',
            'rol'    => 'Super admin',
        ];
    }

    /* ---------- Clientes ---------- */
    public static function clientes(): array
    {
        return [
            [
                'id' => 'CL-0001', 'nombre' => 'María González Rojas', 'cedula' => '1-1234-5678', 'telefono' => '8888-8888',
                'correo' => 'maria.gonzalez@correo.com', 'socios' => ['María Jiménez', 'Pedro Solano'], 'etapa' => 'Aprobado',
                'estado' => 'Apto', 'carpetas' => 3, 'esReferidor' => true, 'referidoPor' => 'María Jiménez', 'tipoReferidor' => 'Socio',
                'registrado' => '03/11/2026',
                'datos' => [
                    'Datos personales' => [
                        'Fecha de nacimiento' => '14/03/1988', 'Estado civil' => 'Casado(a)',
                        'Dirección de domicilio' => 'Barrio Los Ángeles, casa 24', 'Provincia' => 'Limón',
                        'Cantón' => 'Siquirres', 'Distrito' => 'Siquirres', 'Otras señas' => '200 m norte de la escuela',
                        '¿Posee casa propia?' => 'Sí', 'Años de vivir en el domicilio' => '6', '¿Posee vehículo propio?' => 'Sí',
                    ],
                    'Información académica y laboral' => [
                        'Grado académico' => 'Bachillerato universitario', 'Profesión u ocupación' => 'Contadora',
                        'Tipo de ingreso' => 'Asalariado', 'Lugar de trabajo' => 'Cooperativa Agrícola del Caribe',
                        'Actividad de la empresa' => 'Agroindustria', 'Dirección del lugar de trabajo' => 'Siquirres centro',
                        'Ingreso bruto mensual' => '₡1 250 000', 'Ingreso neto mensual' => '₡1 020 000',
                    ],
                    'Información de contacto' => [
                        'Correo electrónico' => 'maria.gonzalez@correo.com', 'Teléfono de casa' => '2768-1100', 'Teléfono del trabajo' => '2768-2200',
                    ],
                    'Información bancaria' => [
                        'Banco donde recibe su salario' => 'Banco Nacional',
                        '¿Recibe su salario en el banco de la gestión?' => 'No',
                        '¿Tiene posibilidad de trasladar su salario al banco de la gestión?' => 'Sí, en el próximo mes',
                    ],
                    'Beneficiario de la póliza de vida' => [
                        'Nombre completo' => 'José González Rojas', 'Número de identificación' => '1-0987-6543',
                        'Parentesco' => 'Esposo', 'Porcentaje de beneficio' => '100%',
                    ],
                ],
            ],
            ['id' => 'CL-0002', 'nombre' => 'Roberto Mora Vargas', 'cedula' => '1-0333-0444', 'telefono' => '8777-6655', 'correo' => 'roberto.mora@correo.com', 'socios' => ['Pedro Solano'], 'etapa' => 'Análisis', 'estado' => 'En revisión', 'carpetas' => 1, 'esReferidor' => true, 'referidoPor' => 'María González', 'tipoReferidor' => 'Cliente', 'registrado' => '05/11/2026', 'datos' => []],
            ['id' => 'CL-0003', 'nombre' => 'Jorge Castro López', 'cedula' => '5-0555-0666', 'telefono' => '8666-5544', 'correo' => '', 'socios' => ['María Jiménez'], 'etapa' => 'No aprobado', 'estado' => 'No apto', 'carpetas' => 2, 'esReferidor' => false, 'referidoPor' => 'María Jiménez', 'tipoReferidor' => 'Socio', 'registrado' => '20/10/2026', 'datos' => []],
            ['id' => 'CL-0004', 'nombre' => 'Andrea Vargas Solís', 'cedula' => '8-0111-0222', 'telefono' => '8555-4433', 'correo' => '', 'socios' => [], 'etapa' => 'Aprobación', 'estado' => 'Sin definir', 'carpetas' => 0, 'esReferidor' => false, 'referidoPor' => 'Roberto Mora', 'tipoReferidor' => 'Cliente', 'registrado' => '02/10/2026', 'datos' => []],
            ['id' => 'CL-0005', 'nombre' => 'Luis Ramírez Mora', 'cedula' => '1-0987-0654', 'telefono' => '8444-3322', 'correo' => '', 'socios' => ['Pedro Solano'], 'etapa' => 'Aprobado', 'estado' => 'Apto', 'carpetas' => 1, 'esReferidor' => false, 'referidoPor' => 'Externo temporal', 'tipoReferidor' => 'Externo', 'registrado' => '01/11/2026', 'datos' => []],
        ];
    }

    public static function cliente(string $id): ?array
    {
        foreach (self::clientes() as $cliente) {
            if ($cliente['id'] === $id) {
                return $cliente;
            }
        }

        return null;
    }

    /* Historial de socios asignados a cada cliente */
    public static function historialSocios(string $clienteId): array
    {
        $historial = [
            'CL-0001' => [
                ['tipo' => 'agregado', 'socio' => 'Pedro Solano', 'fecha' => 'hoy 09:15', 'motivo' => 'Se sumó para trámite BCR'],
                ['tipo' => 'agregado', 'socio' => 'María Jiménez', 'fecha' => '03/11/2026', 'motivo' => 'Asignación inicial'],
            ],
            'CL-0002' => [['tipo' => 'agregado', 'socio' => 'Pedro Solano', 'fecha' => '05/11/2026', 'motivo' => 'Asignación inicial']],
            'CL-0003' => [['tipo' => 'agregado', 'socio' => 'María Jiménez', 'fecha' => '20/10/2026', 'motivo' => 'Asignación inicial']],
            'CL-0005' => [['tipo' => 'agregado', 'socio' => 'Pedro Solano', 'fecha' => '01/11/2026', 'motivo' => 'Asignación inicial']],
        ];

        return $historial[$clienteId] ?? [];
    }

    /* ---------- Carpetas de cada cliente ---------- */
    public static function carpetas(string $clienteId): array
    {
        $carpetas = [
            'CL-0001' => [
                ['id' => 'bac', 'banco' => 'BAC Credomatic', 'nombre' => 'BAC Credomatic', 'documentos' => 7, 'etapa' => 'Aprobado', 'monto' => '₡8 000 000', 'actualizado' => 'hoy 14:22'],
                ['id' => 'scotiabank', 'banco' => 'Scotiabank', 'nombre' => 'Scotiabank', 'documentos' => 4, 'etapa' => 'Aprobado', 'monto' => '₡3 500 000', 'actualizado' => '02/09'],
                ['id' => 'bn', 'banco' => 'Banco Nacional', 'nombre' => 'Banco Nacional', 'documentos' => 2, 'etapa' => 'No aprobado', 'monto' => '₡2 000 000', 'actualizado' => '15/07'],
            ],
            'CL-0002' => [['id' => 'bcr', 'banco' => 'BCR', 'nombre' => 'BCR', 'documentos' => 3, 'etapa' => 'Análisis', 'monto' => '—', 'actualizado' => 'hoy 10:15']],
            'CL-0003' => [
                ['id' => 'bac', 'banco' => 'BAC Credomatic', 'nombre' => 'BAC Credomatic', 'documentos' => 2, 'etapa' => 'No aprobado', 'monto' => '—', 'actualizado' => '20/10'],
                ['id' => 'bcr', 'banco' => 'BCR', 'nombre' => 'BCR', 'documentos' => 1, 'etapa' => 'No aprobado', 'monto' => '—', 'actualizado' => '18/10'],
            ],
            'CL-0005' => [['id' => 'scotiabank', 'banco' => 'Scotiabank', 'nombre' => 'Scotiabank', 'documentos' => 5, 'etapa' => 'Aprobado', 'monto' => '₡5 000 000', 'actualizado' => '01/11']],
        ];

        return $carpetas[$clienteId] ?? [];
    }

    public static function carpeta(string $clienteId, string $carpetaId): ?array
    {
        foreach (self::carpetas($clienteId) as $carpeta) {
            if ($carpeta['id'] === $carpetaId) {
                return $carpeta;
            }
        }

        return null;
    }

    /* Archivos dentro de una carpeta. tipo: pdf | doc | img */
    public static function archivos(string $clienteId, string $carpetaId): array
    {
        $archivos = [
            'CL-0001/bac' => [
                ['nombre' => 'Cédula.pdf', 'tipo' => 'pdf', 'tamano' => '2 MB', 'fecha' => 'hoy 14:22', 'etiqueta' => 'Cédula'],
                ['nombre' => 'Orden patronal.pdf', 'tipo' => 'pdf', 'tamano' => '1 MB', 'fecha' => 'hoy 14:20', 'etiqueta' => 'Orden patronal'],
                ['nombre' => 'Estados de cuenta BAC.pdf', 'tipo' => 'pdf', 'tamano' => '3 MB', 'fecha' => 'hoy 14:18', 'etiqueta' => 'Estados de cuenta'],
                ['nombre' => 'Machote BAC firmado.pdf', 'tipo' => 'pdf', 'tamano' => '340 KB', 'fecha' => 'hoy 14:15', 'etiqueta' => 'Machote firmado'],
                ['nombre' => 'Referencias personales.docx', 'tipo' => 'doc', 'tamano' => '120 KB', 'fecha' => '10/11', 'etiqueta' => 'Referencias'],
                ['nombre' => 'Comprobante ingreso.jpg', 'tipo' => 'img', 'tamano' => '890 KB', 'fecha' => '10/11', 'etiqueta' => null],
                ['nombre' => 'Carta de trabajo.pdf', 'tipo' => 'pdf', 'tamano' => '210 KB', 'fecha' => '10/11', 'etiqueta' => null],
            ],
            'CL-0001/scotiabank' => [
                ['nombre' => 'Cédula.pdf', 'tipo' => 'pdf', 'tamano' => '2 MB', 'fecha' => '02/09', 'etiqueta' => 'Cédula'],
                ['nombre' => 'Orden patronal.pdf', 'tipo' => 'pdf', 'tamano' => '1 MB', 'fecha' => '02/09', 'etiqueta' => 'Orden patronal'],
                ['nombre' => 'Machote Scotiabank.pdf', 'tipo' => 'pdf', 'tamano' => '290 KB', 'fecha' => '02/09', 'etiqueta' => 'Machote firmado'],
                ['nombre' => 'Estados de cuenta.pdf', 'tipo' => 'pdf', 'tamano' => '2.4 MB', 'fecha' => '02/09', 'etiqueta' => 'Estados de cuenta'],
            ],
            'CL-0001/bn' => [
                ['nombre' => 'Cédula.pdf', 'tipo' => 'pdf', 'tamano' => '2 MB', 'fecha' => '15/07', 'etiqueta' => 'Cédula'],
                ['nombre' => 'Solicitud.pdf', 'tipo' => 'pdf', 'tamano' => '180 KB', 'fecha' => '15/07', 'etiqueta' => null],
            ],
            'CL-0002/bcr' => [
                ['nombre' => 'Cédula.pdf', 'tipo' => 'pdf', 'tamano' => '2 MB', 'fecha' => 'hoy 10:15', 'etiqueta' => 'Cédula'],
                ['nombre' => 'Formulario BCR.pdf', 'tipo' => 'pdf', 'tamano' => '300 KB', 'fecha' => 'hoy 10:10', 'etiqueta' => 'Machote firmado'],
                ['nombre' => 'Estados de cuenta.pdf', 'tipo' => 'pdf', 'tamano' => '1.8 MB', 'fecha' => 'hoy 10:05', 'etiqueta' => 'Estados de cuenta'],
            ],
            'CL-0005/scotiabank' => [
                ['nombre' => 'Cédula.pdf', 'tipo' => 'pdf', 'tamano' => '2 MB', 'fecha' => '01/11', 'etiqueta' => 'Cédula'],
                ['nombre' => 'Orden patronal.pdf', 'tipo' => 'pdf', 'tamano' => '1 MB', 'fecha' => '01/11', 'etiqueta' => 'Orden patronal'],
                ['nombre' => 'Machote Scotiabank.pdf', 'tipo' => 'pdf', 'tamano' => '290 KB', 'fecha' => '01/11', 'etiqueta' => 'Machote firmado'],
            ],
        ];

        return $archivos[$clienteId . '/' . $carpetaId] ?? [];
    }

    /* ---------- Rebajos (deudas que se descuentan del préstamo) ---------- */
    public static function rebajos(string $clienteId): array
    {
        $rebajos = [
            'CL-0001' => [
                ['id' => 'RB-01', 'acreedor' => 'Gollo', 'monto' => 300000, 'motivo' => 'Cuenta en cobro con Gollo, aparece en el CIC.', 'fecha' => '04/11/2026'],
            ],
            'CL-0002' => [
                ['id' => 'RB-02', 'acreedor' => 'Instacredit', 'monto' => 450000, 'motivo' => 'Préstamo atrasado.', 'fecha' => '06/11/2026'],
                ['id' => 'RB-03', 'acreedor' => 'Importadora Monge', 'monto' => 120000, 'motivo' => 'Saldo de electrodoméstico en mora (2 cuotas).', 'fecha' => '06/11/2026'],
            ],
            'CL-0003' => [
                ['id' => 'RB-04', 'acreedor' => 'Credix', 'monto' => 800000, 'motivo' => 'Tarjeta en cobro judicial.', 'fecha' => '21/10/2026'],
            ],
        ];

        return $rebajos[$clienteId] ?? [];
    }

    /* ---------- Préstamos ---------- */
    public static function prestamos(): array
    {
        return [
            ['id' => 'P-0001', 'clienteId' => 'CL-0001', 'cliente' => 'María González Rojas', 'cedula' => '1-1234-5678', 'banco' => 'BAC Credomatic', 'etapa' => 'Aprobado', 'fecha' => '04/11/2026', 'monto' => 8000000],
            ['id' => 'P-0002', 'clienteId' => 'CL-0001', 'cliente' => 'María González Rojas', 'cedula' => '1-1234-5678', 'banco' => 'Scotiabank', 'etapa' => 'Aprobado', 'fecha' => '03/11/2026', 'monto' => 3500000],
            ['id' => 'P-0003', 'clienteId' => 'CL-0001', 'cliente' => 'María González Rojas', 'cedula' => '1-1234-5678', 'banco' => 'Banco Nacional', 'etapa' => 'No aprobado', 'fecha' => '03/11/2026', 'monto' => 2000000],
            ['id' => 'P-0004', 'clienteId' => 'CL-0002', 'cliente' => 'Roberto Mora Vargas', 'cedula' => '1-0333-0444', 'banco' => 'BCR', 'etapa' => 'Análisis', 'fecha' => '05/11/2026', 'monto' => null],
            ['id' => 'P-0005', 'clienteId' => 'CL-0003', 'cliente' => 'Jorge Castro López', 'cedula' => '5-0555-0666', 'banco' => 'BAC Credomatic', 'etapa' => 'No aprobado', 'fecha' => '20/10/2026', 'monto' => null],
            ['id' => 'P-0006', 'clienteId' => 'CL-0003', 'cliente' => 'Jorge Castro López', 'cedula' => '5-0555-0666', 'banco' => 'BCR', 'etapa' => 'No aprobado', 'fecha' => '20/10/2026', 'monto' => null],
            ['id' => 'P-0007', 'clienteId' => 'CL-0005', 'cliente' => 'Luis Ramírez Mora', 'cedula' => '1-0987-0654', 'banco' => 'Scotiabank', 'etapa' => 'Aprobado', 'fecha' => '01/11/2026', 'monto' => 5000000],
        ];
    }

    public static function prestamosDe(string $clienteId): array
    {
        return array_values(array_filter(self::prestamos(), fn ($p) => $p['clienteId'] === $clienteId));
    }

    /* ---------- Socios ---------- */
    public static function socios(): array
    {
        return [
            ['id' => 'S-01', 'nombre' => 'María Jiménez', 'correo' => 'maria@si.cr', 'cedula' => '3-0456-0789', 'telefono' => '8811-2233', 'estado' => 'Activa', 'clientes' => 2, 'comision' => 2150000],
            ['id' => 'S-02', 'nombre' => 'Pedro Solano', 'correo' => 'pedro@si.cr', 'cedula' => '2-0789-0123', 'telefono' => '8822-4455', 'estado' => 'Activa', 'clientes' => 3, 'comision' => 1480000],
        ];
    }

    /* ---------- Referidos ---------- */
    public static function referidos(): array
    {
        return [
            ['id' => 'R-001', 'nombre' => 'Roberto Mora', 'cedula' => '1-0333-0444', 'telefono' => '8777-6655', 'referidor' => 'María González', 'tipo' => 'Cliente', 'fecha' => '05/11/2026', 'estado' => 'En gestión', 'comision' => null, 'clienteId' => 'CL-0002'],
            ['id' => 'R-002', 'nombre' => 'Andrea Vargas', 'cedula' => '8-0111-0222', 'telefono' => '8555-4433', 'referidor' => 'María González', 'tipo' => 'Cliente', 'fecha' => '02/10/2026', 'estado' => 'Convertido', 'comision' => 40000, 'clienteId' => 'CL-0004'],
            ['id' => 'R-003', 'nombre' => 'Jorge Castro', 'cedula' => '5-0555-0666', 'telefono' => '8666-5544', 'referidor' => 'María Jiménez', 'tipo' => 'Socio', 'fecha' => '01/11/2026', 'estado' => 'Convertido', 'comision' => null, 'clienteId' => 'CL-0003'],
            ['id' => 'R-004', 'nombre' => 'Sofía Rojas', 'cedula' => '1-1111-2222', 'telefono' => '8333-2211', 'referidor' => 'Roberto Mora', 'tipo' => 'Cliente', 'fecha' => '28/10/2026', 'estado' => 'En gestión', 'comision' => null, 'clienteId' => null],
        ];
    }

    /* Referidos que trajo un cliente (pestaña "Como referidor") */
    public static function referidosDe(string $nombreCliente): array
    {
        return array_values(array_filter(
            self::referidos(),
            fn ($r) => str_starts_with($nombreCliente, $r['referidor'])
        ));
    }

    /* ---------- Comisiones ---------- */
    public static function comisiones(): array
    {
        return [
            ['id' => 'C-01', 'beneficiario' => 'María Jiménez', 'tipo' => 'Socio', 'telefono' => '8811-2233', 'cliente' => 'María González', 'base' => 8000000, 'porcentaje' => 1.5, 'monto' => 120000, 'estado' => 'Pagada'],
            ['id' => 'C-02', 'beneficiario' => 'Roberto Mora', 'tipo' => 'Referidor (cliente)', 'telefono' => '8777-6655', 'cliente' => 'María González', 'base' => 8000000, 'porcentaje' => 0.5, 'monto' => 40000, 'estado' => 'Pendiente'],
            ['id' => 'C-03', 'beneficiario' => 'Pedro Solano', 'tipo' => 'Socio', 'telefono' => '8822-4455', 'cliente' => 'Luis Ramírez', 'base' => 3500000, 'porcentaje' => 1.5, 'monto' => 52500, 'estado' => 'Pagada'],
            ['id' => 'C-04', 'beneficiario' => 'María González', 'tipo' => 'Referidor (cliente)', 'telefono' => '8888-8888', 'cliente' => 'Roberto Mora', 'base' => 7000000, 'porcentaje' => 0.5, 'monto' => 35000, 'estado' => 'Pendiente'],
        ];
    }

    /* ---------- Bancos y sus documentos base ---------- */
    public static function bancos(): array
    {
        return [
            ['id' => 'BAC', 'nombre' => 'BAC Credomatic', 'activo' => true, 'clientes' => 34, 'documentos' => [
                ['nombre' => 'Formulario de solicitud personal', 'tipo' => 'PDF', 'obligatorio' => true, 'actualizado' => '10/10/2026'],
                ['nombre' => 'Política de crédito personal', 'tipo' => 'PDF', 'obligatorio' => true, 'actualizado' => '05/09/2026'],
                ['nombre' => 'Requisitos para orden patronal', 'tipo' => 'DOCX', 'obligatorio' => false, 'actualizado' => '01/08/2026'],
            ]],
            ['id' => 'BN', 'nombre' => 'Banco Nacional', 'activo' => true, 'clientes' => 28, 'documentos' => [
                ['nombre' => 'Machote orden patronal', 'tipo' => 'PDF', 'obligatorio' => true, 'actualizado' => '02/09/2026'],
                ['nombre' => 'Solicitud de crédito', 'tipo' => 'PDF', 'obligatorio' => true, 'actualizado' => '15/07/2026'],
            ]],
            ['id' => 'SC', 'nombre' => 'Scotiabank', 'activo' => true, 'clientes' => 19, 'documentos' => [
                ['nombre' => 'Formulario Scotiabank', 'tipo' => 'PDF', 'obligatorio' => true, 'actualizado' => '20/10/2026'],
            ]],
            ['id' => 'BCR', 'nombre' => 'BCR', 'activo' => true, 'clientes' => 7, 'documentos' => [
                ['nombre' => 'Requisitos BCR', 'tipo' => 'PDF', 'obligatorio' => false, 'actualizado' => '18/10/2026'],
            ]],
        ];
    }

    /* ---------- Machotes ---------- */
    public static function machotes(): array
    {
        return [
            ['id' => 'M-001', 'nombre' => 'Machote BAC — Solicitud personal', 'banco' => 'BAC Credomatic', 'tipo' => 'PDF', 'archivo' => 'machote_bac_solicitud.pdf', 'actualizado' => '10/10/2026'],
            ['id' => 'M-002', 'nombre' => 'Machote BN — Orden patronal', 'banco' => 'Banco Nacional', 'tipo' => 'PDF', 'archivo' => 'machote_bn_orden.pdf', 'actualizado' => '02/09/2026'],
            ['id' => 'M-003', 'nombre' => 'Machote Scotiabank — Formulario', 'banco' => 'Scotiabank', 'tipo' => 'DOCX', 'archivo' => 'machote_scotia.docx', 'actualizado' => '20/10/2026'],
        ];
    }

    /* ---------- Buró de crédito ---------- */
    public static function buro(): array
    {
        return [
            ['clienteId' => 'CL-0001', 'nombre' => 'María González Rojas', 'cic' => '1', 'nivel' => 'Bajo', 'negativas' => 0, 'positivas' => 2, 'juicios' => 0, 'entidades' => 'BAC, Banco Nacional', 'registrado' => '03/11/2026'],
            ['clienteId' => 'CL-0002', 'nombre' => 'Roberto Mora Vargas', 'cic' => '3', 'nivel' => 'Medio', 'negativas' => 2, 'positivas' => 1, 'juicios' => 0, 'entidades' => 'BAC, Scotiabank', 'registrado' => '05/11/2026'],
            ['clienteId' => 'CL-0003', 'nombre' => 'Jorge Castro López', 'cic' => '0', 'nivel' => 'Alto', 'negativas' => 4, 'positivas' => 0, 'juicios' => 1, 'entidades' => '4 entidades', 'registrado' => '20/10/2026'],
            ['clienteId' => 'CL-0004', 'nombre' => 'Andrea Vargas Solís', 'cic' => '10', 'nivel' => 'Bajo', 'negativas' => 0, 'positivas' => 0, 'juicios' => 0, 'entidades' => '—', 'registrado' => '02/10/2026'],
            ['clienteId' => 'CL-0005', 'nombre' => 'Luis Ramírez Mora', 'cic' => '1', 'nivel' => 'Bajo', 'negativas' => 0, 'positivas' => 3, 'juicios' => 0, 'entidades' => 'Scotiabank', 'registrado' => '01/11/2026'],
        ];
    }

    public static function buroDe(string $clienteId): ?array
    {
        foreach (self::buro() as $registro) {
            if ($registro['clienteId'] === $clienteId) {
                return $registro;
            }
        }

        return null;
    }

    /* ---------- Usuarios del sistema (Seguridad y acceso) ---------- */
    public static function usuarios(): array
    {
        return [
            ['nombre' => 'Carlos Rodríguez', 'correo' => 'admin@si.cr', 'rol' => 'Super admin', 'estado' => 'Activa', 'ultimoAcceso' => 'hoy 08:12'],
            ['nombre' => 'María Jiménez', 'correo' => 'maria@si.cr', 'rol' => 'Socio', 'estado' => 'Activa', 'ultimoAcceso' => 'ayer 17:40'],
            ['nombre' => 'Pedro Solano', 'correo' => 'pedro@si.cr', 'rol' => 'Socio', 'estado' => 'Activa', 'ultimoAcceso' => '05/12/2026'],
        ];
    }

    /* ---------- Dashboard ---------- */
    public static function dashboard(): array
    {
        return [
            /* Préstamos de los últimos 6 meses */
            'porMes' => [
                'meses'       => ['Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                'solicitados' => [3, 5, 4, 6, 7, 4],
                'aprobados'   => [2, 3, 2, 4, 5, 3],
            ],
            /* Meta de monto aprobado del mes */
            'metaMensual' => 20000000,
            'pendientes' => [
                ['icono' => 'alert', 'color' => 'ambar', 'titulo' => 'Roberto Mora — falta orden patronal', 'detalle' => 'Carpeta BCR · Análisis', 'accion' => 'Revisar'],
                ['icono' => 'page', 'color' => 'rojo', 'titulo' => 'Jorge Castro — documentación incompleta', 'detalle' => 'Carpeta BAC · No aprobado', 'accion' => 'Completar'],
                ['icono' => 'check-circle', 'color' => 'verde', 'titulo' => 'Luis Ramírez — aprobado Scotiabank', 'detalle' => 'Listo para desembolso', 'accion' => 'Aprobado'],
                ['icono' => 'time', 'color' => 'azul', 'titulo' => 'Andrea Vargas — sin socio asignado', 'detalle' => 'Etapa Aprobación', 'accion' => 'Asignar'],
            ],
            'actividad' => [
                ['color' => 'morado', 'texto' => '<b>María Jiménez</b> asignada a <b>María González</b>', 'hace' => 'hace 15 min'],
                ['color' => 'verde', 'texto' => '<b>Luis Ramírez</b> aprobado en <b>Scotiabank</b>', 'hace' => 'hace 1 h'],
                ['color' => 'azul', 'texto' => 'Nueva carpeta creada: <b>BCR · Roberto Mora</b>', 'hace' => 'hace 2 h'],
                ['color' => 'ambar', 'texto' => 'Comisión pendiente de <b>Roberto Mora</b> (₡40 000)', 'hace' => 'ayer'],
                ['color' => 'verde', 'texto' => 'Comisión pagada a <b>Pedro Solano</b> (₡52 500)', 'hace' => 'ayer'],
                ['color' => 'azul', 'texto' => 'Cliente <b>Andrea Vargas</b> registrado', 'hace' => '02/10'],
            ],
        ];
    }

    /* ---------- Catálogos (Configuración) ---------- */
    public static function etapasProceso(): array
    {
        return [
            ['nombre' => 'Análisis', 'color' => 'azul', 'activa' => true],
            ['nombre' => 'Aprobación', 'color' => 'ambar', 'activa' => true],
            ['nombre' => 'Aprobado', 'color' => 'verde', 'activa' => true],
            ['nombre' => 'No aprobado', 'color' => 'rojo', 'activa' => true],
        ];
    }

    public static function etapasPrestamo(): array
    {
        return [
            ['nombre' => 'Análisis', 'color' => 'azul', 'activa' => true, 'final' => false, 'aprobacion' => false, 'prestamos' => 1],
            ['nombre' => 'Aprobación', 'color' => 'ambar', 'activa' => true, 'final' => false, 'aprobacion' => false, 'prestamos' => 0],
            ['nombre' => 'Aprobado', 'color' => 'verde', 'activa' => true, 'final' => true, 'aprobacion' => true, 'prestamos' => 3],
            ['nombre' => 'No aprobado', 'color' => 'rojo', 'activa' => true, 'final' => true, 'aprobacion' => false, 'prestamos' => 3],
        ];
    }

    public static function estadosInternos(): array
    {
        return [
            ['nombre' => 'Apto', 'color' => 'verde', 'descripcion' => 'Apto para préstamo'],
            ['nombre' => 'En revisión', 'color' => 'ambar', 'descripcion' => 'Requiere análisis'],
            ['nombre' => 'No apto', 'color' => 'rojo', 'descripcion' => 'No califica'],
        ];
    }

    public static function codigosCic(): array
    {
        return [
            ['codigo' => '0', 'significado' => 'Historial negativo', 'nivel' => 'Alto'],
            ['codigo' => '1', 'significado' => 'Buen historial', 'nivel' => 'Bajo'],
            ['codigo' => '3', 'significado' => 'Historial regular', 'nivel' => 'Medio'],
            ['codigo' => '10', 'significado' => 'No aplica', 'nivel' => null],
        ];
    }

    public static function tiposReferidor(): array
    {
        return [
            ['tipo' => 'Socio', 'cuenta' => true, 'color' => 'morado', 'descripcion' => 'Asesor externo con cuenta'],
            ['tipo' => 'Cliente', 'cuenta' => true, 'color' => 'azul', 'descripcion' => 'Cliente que recomendó a otro'],
            ['tipo' => 'Externo temporal', 'cuenta' => false, 'color' => 'gris', 'descripcion' => 'Solo para comisión manual'],
        ];
    }

    /* ============================================================
       REGISTRO POR ENLACE (el cliente llena su propio formulario)
       ============================================================ */

    /* Enlaces de registro generados.
       estado: Pendiente | En progreso | Enviado | Usado | Vencido | Anulado */
    public static function enlaces(): array
    {
        return [
            ['id' => 'ENL-006', 'token' => 'demo', 'para' => 'Karla Solano', 'telefono' => '8712-3344', 'generado' => 'hoy 09:40', 'vence' => '12/12/2026 09:40', 'estado' => 'Pendiente', 'avance' => 0, 'por' => 'Carlos Rodríguez'],
            ['id' => 'ENL-005', 'token' => 'demo', 'para' => 'Diego Araya', 'telefono' => '8655-1020', 'generado' => 'ayer 16:05', 'vence' => '11/12/2026 16:05', 'estado' => 'En progreso', 'avance' => 3, 'por' => 'Carlos Rodríguez'],
            ['id' => 'ENL-004', 'token' => 'demo', 'para' => 'Ana Lucía Méndez', 'telefono' => '8890-4512', 'generado' => '07/12/2026', 'vence' => '10/12/2026', 'estado' => 'Enviado', 'avance' => 6, 'por' => 'Carlos Rodríguez'],
            ['id' => 'ENL-003', 'token' => 'demo', 'para' => 'Carlos Pérez Vega', 'telefono' => '8301-7788', 'generado' => '06/12/2026', 'vence' => '09/12/2026', 'estado' => 'Enviado', 'avance' => 6, 'por' => 'María Jiménez'],
            ['id' => 'ENL-002', 'token' => 'vencido', 'para' => 'Mario Quesada', 'telefono' => '8999-1122', 'generado' => '01/12/2026', 'vence' => '04/12/2026', 'estado' => 'Vencido', 'avance' => 2, 'por' => 'Carlos Rodríguez'],
            ['id' => 'ENL-001', 'token' => 'usado', 'para' => 'Luis Ramírez', 'telefono' => '8444-3322', 'generado' => '28/10/2026', 'vence' => '31/10/2026', 'estado' => 'Usado', 'avance' => 6, 'por' => 'Carlos Rodríguez'],
        ];
    }

    /* Solicitudes enviadas por clientes, pendientes de revisión.
       estado: Por revisar | Corrección pedida */
    public static function solicitudes(): array
    {
        return [
            [
                'id' => 'SOL-002', 'enlace' => 'ENL-004', 'enviado' => 'hoy 08:42', 'estado' => 'Por revisar',
                'nombre' => 'Ana Lucía', 'apellidos' => 'Méndez Castro', 'cedula' => '7-0245-0981', 'telefono' => '8890-4512',
                'cedulaRepetida' => false,
                'fotos' => ['frente' => 'assets/images/demo/cedula-frente.svg', 'reverso' => 'assets/images/demo/cedula-reverso.svg'],
                'secciones' => [
                    'Datos personales' => [
                        'Fecha de nacimiento' => '22/06/1975', 'Estado civil' => 'Divorciado(a)',
                        'Provincia' => 'Limón', 'Cantón' => 'Siquirres', 'Distrito' => 'Pacuarito',
                        'Dirección de domicilio' => 'Urbanización El Mango, casa 12', 'Otras señas' => 'Portón verde, frente al parque',
                        '¿Posee casa propia?' => 'Sí', 'Años de vivir en el domicilio' => '14', '¿Posee vehículo propio?' => 'No',
                    ],
                    'Trabajo e ingresos' => [
                        'Grado académico' => 'Secundaria completa', 'Profesión u ocupación' => 'Asistente administrativa',
                        'Tipo de ingreso' => 'Asalariado', 'Lugar de trabajo' => 'Municipalidad de Siquirres',
                        'Actividad de la empresa' => 'Sector público', 'Dirección del lugar de trabajo' => 'Siquirres centro',
                        'Ingreso bruto mensual' => '₡780 000', 'Ingreso neto mensual' => '₡640 000',
                    ],
                    'Contacto y banco' => [
                        'Correo electrónico' => 'analu.mendez@correo.com', 'Teléfono de casa' => '2768-5530', 'Teléfono del trabajo' => '2768-0101',
                        'Banco donde recibe su salario' => 'BCR', '¿Podría trasladar su salario a otro banco si el trámite lo pide?' => 'Sí',
                    ],
                ],
            ],
            [
                'id' => 'SOL-001', 'enlace' => 'ENL-003', 'enviado' => 'ayer 19:15', 'estado' => 'Por revisar',
                'nombre' => 'Carlos', 'apellidos' => 'Pérez Vega', 'cedula' => '1-1567-0234', 'telefono' => '8301-7788',
                'cedulaRepetida' => false,
                'fotos' => ['frente' => 'assets/images/demo/cedula-frente.svg', 'reverso' => null],
                'secciones' => [
                    'Datos personales' => [
                        'Fecha de nacimiento' => '03/09/1990', 'Estado civil' => 'Soltero(a)',
                        'Provincia' => 'Limón', 'Cantón' => 'Guácimo', 'Distrito' => 'Guácimo',
                        'Dirección de domicilio' => 'Barrio La Colina', 'Otras señas' => '',
                        '¿Posee casa propia?' => 'No', 'Años de vivir en el domicilio' => '3', '¿Posee vehículo propio?' => 'Sí',
                    ],
                    'Trabajo e ingresos' => [
                        'Grado académico' => 'Técnico', 'Profesión u ocupación' => 'Mecánico',
                        'Tipo de ingreso' => 'Independiente', 'Lugar de trabajo' => 'Taller propio',
                        'Actividad de la empresa' => 'Mecánica automotriz', 'Dirección del lugar de trabajo' => 'Guácimo, 100 m sur del Banco Nacional',
                        'Ingreso bruto mensual' => '₡950 000', 'Ingreso neto mensual' => '',
                    ],
                    'Contacto y banco' => [
                        'Correo electrónico' => '', 'Teléfono de casa' => '', 'Teléfono del trabajo' => '2716-4420',
                        'Banco donde recibe su salario' => 'Banco Nacional', '¿Podría trasladar su salario a otro banco si el trámite lo pide?' => 'No estoy seguro',
                    ],
                ],
            ],
        ];
    }

    public static function solicitud(string $id): ?array
    {
        foreach (self::solicitudes() as $solicitud) {
            if ($solicitud['id'] === $id) {
                return $solicitud;
            }
        }

        return null;
    }

    /* Listas para el formulario del cliente */
    public static function opcionesRegistro(): array
    {
        return [
            'provincias' => ['San José', 'Alajuela', 'Cartago', 'Heredia', 'Guanacaste', 'Puntarenas', 'Limón'],
            'estadoCivil' => ['Soltero(a)', 'Casado(a)', 'Unión libre', 'Divorciado(a)', 'Viudo(a)'],
            'grados' => ['Primaria', 'Secundaria incompleta', 'Secundaria completa', 'Técnico', 'Universidad incompleta', 'Bachillerato universitario', 'Licenciatura o más'],
            'bancos' => ['Banco Nacional', 'BCR', 'Banco Popular', 'BAC Credomatic', 'Scotiabank', 'Davivienda', 'Promerica', 'Otro'],
        ];
    }
}
