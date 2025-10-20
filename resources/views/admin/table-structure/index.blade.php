@extends('layouts.admin')

@section('title', 'Table Structure')
@section('subtitle', 'Database Table Information')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Database Tables</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Table Name</th>
                                <th>Rows</th>
                                <th>Size (KB)</th>
                                <th>Engine</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tablesWithStats as $table)
                                <tr>
                                    <td>
                                        <strong>{{ $table['name'] }}</strong>
                                        @if(strpos($table['name'], 'fixtures') !== false)
                                            <span class="badge bg-primary ms-2">Fixtures</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($table['rows']) }}</td>
                                    <td>{{ $table['size_kb'] }}</td>
                                    <td>{{ $table['engine'] ?? 'Unknown' }}</td>
                                    <td>
                                        <a href="{{ route('admin.table-structure.show', $table['name']) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>View Structure
                                        </a>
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
@endsection
