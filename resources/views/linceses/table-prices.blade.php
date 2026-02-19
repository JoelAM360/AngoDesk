@extends('layouts.layout')

@section('title', 'Tabela de Preços')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Tabela de Preços das Licenças</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Tabela de Preços</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================== TABELA DE PREÇOS ================== --}}
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="text-center mb-4 text-warning fw-bold">
                            <i class="fas fa-handshake me-2"></i> PARCEIRO - NÍVEL 1
                        </h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-warning text-center">
                                    <tr>
                                        <th>Perf</th>
                                        <th>Offline</th>
                                        <th>Online solo (1 User)</th>
                                        <th>Online Team (3 Users)</th>
                                        <th>Online Business (5 Users)</th>
                                        <th>Online Enterprise (8 Users)</th>
                                        <th>Online User Ilimitado</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr>
                                        <td><strong>Software Anual</strong></td>
                                        <td>10.000 akz</td>
                                        <td>12.500 akz</td>
                                        <td>14.500 akz</td>
                                        <td>16.500 akz</td>
                                        <td>18.500 akz</td>
                                        <td>20.500 akz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Software Semestral</strong></td>
                                        <td>5.000 akz</td>
                                        <td>6.250 akz</td>
                                        <td>7.250 akz</td>
                                        <td>8.250 akz</td>
                                        <td>9.250 akz</td>
                                        <td>10.250 akz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA Semestral</strong></td>
                                        <td>5.000 akz</td>
                                        <td>5.000 akz</td>
                                        <td>5.000 akz</td>
                                        <td>5.000 akz</td>
                                        <td>5.000 akz</td>
                                        <td>5.000 akz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA Anual</strong></td>
                                        <td>10.000 akz</td>
                                        <td>10.000 akz</td>
                                        <td>10.000 akz</td>
                                        <td>10.000 akz</td>
                                        <td>10.000 akz</td>
                                        <td>10.000 akz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA / WhatsApp Semestral</strong></td>
                                        <td>8.000 akz</td>
                                        <td>8.000 akz</td>
                                        <td>8.000 akz</td>
                                        <td>8.000 akz</td>
                                        <td>8.000 akz</td>
                                        <td>8.000 akz</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA / WhatsApp Anual</strong></td>
                                        <td>16.000 akz</td>
                                        <td>16.000 akz</td>
                                        <td>16.000 akz</td>
                                        <td>16.000 akz</td>
                                        <td>16.000 akz</td>
                                        <td>16.000 akz</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- =================== PARCEIRO N2 =================== --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="text-center mb-4 text-warning fw-bold">
                            <i class="fas fa-handshake me-2"></i> PARCEIRO - NÍVEL 2
                        </h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-warning text-center">
                                    <tr>
                                        <th>Perf</th>
                                        <th>Offline</th>
                                        <th>Online</th>
                                        <th>Online Team (3 Users)</th>
                                        <th>Online Business (5 Users)</th>
                                        <th>Online Enterprise (8 Users)</th>
                                        <th>Online User Ilimitado</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr>
                                        <td><strong>Software Anual</strong></td>
                                        <td>7.000 akz</td>
                                        <td>9.500 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Software Semestral</strong></td>
                                        <td>3.500 akz</td>
                                        <td>4.750 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA Semestral</strong></td>
                                        <td>3.500 akz</td>
                                        <td>3.500 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA Anual</strong></td>
                                        <td>7.000 akz</td>
                                        <td>7.000 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA / WhatsApp Semestral</strong></td>
                                        <td>3.500 akz</td>
                                        <td>3.500 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>IA / WhatsApp Anual</strong></td>
                                        <td>7.000 akz</td>
                                        <td>7.000 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mensalidade</strong></td>
                                        <td>17.000 akz</td>
                                        <td>17.000 akz</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
