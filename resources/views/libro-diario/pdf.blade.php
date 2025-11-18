<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Libro Diario - {{ $filters['fecha_inicio'] ?? 'Reporte' }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .filters {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        .filter-item {
            margin-bottom: 3px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        
        .table td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 10px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-left {
            text-align: left;
        }
        
        .totals {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .debe {
            color: #dc3545;
        }
        
        .haber {
            color: #28a745;
        }
        
        .diferencia {
            color: #ffc107;
        }
        
        .balanced {
            color: #28a745;
        }
        
        .unbalanced {
            color: #dc3545;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            text-align: center;
            color: #666;
        }
        
        .no-records {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }
        
        .registro-count {
            font-size: 11px;
            margin-bottom: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <div class="company-name">HOTEL SYSTEM</div>
        <div class="report-title">LIBRO DIARIO CONTABLE</div>
        <div>Generado el: {{ date('d/m/Y H:i:s') }}</div>
    </div>
    
    <!-- Filtros aplicados -->
    @if($filters && (isset($filters['fecha_inicio']) || isset($filters['fecha_fin']) || isset($filters['cuenta']) || isset($filters['tipo'])))
    <div class="filters">
        <strong>Filtros aplicados:</strong>
        <div class="filter-item">
            @if(isset($filters['fecha_inicio']) && $filters['fecha_inicio'])
                Fecha inicio: {{ $filters['fecha_inicio'] }}
            @endif
            @if(isset($filters['fecha_fin']) && $filters['fecha_fin'])
                - Fecha fin: {{ $filters['fecha_fin'] }}
            @endif
        </div>
        @if(isset($filters['cuenta']) && $filters['cuenta'])
        <div class="filter-item">Cuenta: {{ $filters['cuenta'] }}</div>
        @endif
        @if(isset($filters['tipo']) && $filters['tipo'])
        <div class="filter-item">Tipo: {{ ucfirst($filters['tipo']) }}</div>
        @endif
    </div>
    @endif
    
    <!-- Conteo de registros -->
    <div class="registro-count">
        Total de registros: {{ number_format($registros->count()) }}
    </div>
    
    <!-- Tabla de registros -->
    @if($registros->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th width="10%">Fecha</th>
                <th width="20%">Cuenta</th>
                <th width="30%">Descripción</th>
                <th width="10%">Referencia</th>
                <th width="10%">Tipo</th>
                <th width="15%" class="text-right">Monto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registros as $registro)
            <tr>
                <td class="text-center">{{ date('d/m/Y', strtotime($registro->fecha)) }}</td>
                <td>{{ $registro->cuenta }}</td>
                <td>
                    {{ $registro->descripcion }}
                    @if($registro->modulo_origen)
                    <br><small style="color: #666;">Módulo: {{ $registro->modulo_origen }}</small>
                    @endif
                </td>
                <td class="text-center">{{ $registro->referencia ?: '-' }}</td>
                <td class="text-center">
                    <span class="{{ $registro->tipo === 'debe' ? 'debe' : 'haber' }}">
                        {{ strtoupper($registro->tipo) }}
                    </span>
                </td>
                <td class="text-right">
                    ${{ number_format($registro->monto, 2, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-records">
        No se encontraron registros para los filtros seleccionados
    </div>
    @endif
    
    <!-- Totales -->
    @if($totales && $registros->count() > 0)
    <div class="totals">
        <div class="total-row">
            <span>TOTAL DEBE:</span>
            <span class="debe">${{ number_format($totales['debe'], 2, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>TOTAL HABER:</span>
            <span class="haber">${{ number_format($totales['haber'], 2, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>DIFERENCIA:</span>
            <span class="diferencia {{ $totales['diferencia'] == 0 ? 'balanced' : 'unbalanced' }}">
                ${{ number_format($totales['diferencia'], 2, ',', '.') }}
                @if($totales['diferencia'] != 0)
                (NO CUADRADO)
                @else
                (CUADRADO)
                @endif
            </span>
        </div>
    </div>
    @endif
    
    <!-- Pie de página -->
    <div class="footer">
        Generado por Sistema Hotelero • {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>