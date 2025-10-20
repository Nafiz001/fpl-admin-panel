@extends('layouts.admin')

@section('title', 'Table Structure - ' . $tableName)
@section('subtitle', 'Detailed Information for table: ' . $tableName)

@section('content')
<div class="row">
    <!-- Table Statistics -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Table Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-primary">{{ number_format($stats['row_count']) }}</div>
                            <small class="text-muted">Rows</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-success">{{ $stats['size_mb'] }} MB</div>
                            <small class="text-muted">Size</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-info">{{ count($structure) }}</div>
                            <small class="text-muted">Columns</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-warning">{{ $stats['auto_increment'] ?? 'N/A' }}</div>
                            <small class="text-muted">Auto Inc.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Structure -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-columns me-2"></i>Column Structure</h6>
                <a href="{{ route('admin.table-structure.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Tables
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Field</th>
                                <th>Type</th>
                                <th>Null</th>
                                <th>Key</th>
                                <th>Default</th>
                                <th>Extra</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($structure as $column)
                                <tr>
                                    <td>
                                        <strong>{{ $column->Field }}</strong>
                                        @if($column->Field === 'id')
                                            <span class="badge bg-primary ms-1">PK</span>
                                        @elseif(strpos($column->Field, '_id') !== false)
                                            <span class="badge bg-info ms-1">FK</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code>{{ $column->Type }}</code>
                                    </td>
                                    <td>
                                        @if($column->Null === 'YES')
                                            <span class="text-warning">✓ NULL</span>
                                        @else
                                            <span class="text-danger">✗ NOT NULL</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($column->Key === 'PRI')
                                            <span class="badge bg-primary">PRIMARY</span>
                                        @elseif($column->Key === 'UNI')
                                            <span class="badge bg-warning">UNIQUE</span>
                                        @elseif($column->Key === 'MUL')
                                            <span class="badge bg-info">INDEX</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($column->Default !== null)
                                            <code>{{ $column->Default }}</code>
                                        @else
                                            <span class="text-muted">NULL</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($column->Extra)
                                            <span class="badge bg-success">{{ $column->Extra }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sample Data -->
@if($sampleData->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-eye me-2"></i>Sample Data (First 5 Rows)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                @if($sampleData->isNotEmpty())
                                    @foreach(array_keys($sampleData->first()) as $key)
                                        <th>{{ $key }}</th>
                                    @endforeach
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sampleData as $row)
                                <tr>
                                    @foreach($row as $key => $value)
                                        <td>
                                            @if($value === null)
                                                <span class="text-muted">NULL</span>
                                            @elseif(strlen($value) > 50)
                                                <span title="{{ $value }}">{{ substr($value, 0, 50) }}...</span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($stats['row_count'] > 5)
                    <div class="text-muted mt-2">
                        <small>Showing 5 of {{ number_format($stats['row_count']) }} total rows</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-3">
                        <a href="{{ route('admin.dml.update') }}?table={{ $tableName }}"
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-edit me-1"></i>Update Data
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.dml.insert') }}?table={{ $tableName }}"
                           class="btn btn-outline-success btn-sm w-100">
                            <i class="fas fa-plus me-1"></i>Insert Data
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.dml.delete') }}?table={{ $tableName }}"
                           class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i>Delete Data
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.query.select') }}"
                           class="btn btn-outline-info btn-sm w-100">
                            <i class="fas fa-search me-1"></i>Query Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
