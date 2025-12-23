@extends('admin2.layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6 ">
                    <!-- Start generate_url model -->
                    @include('admin2.partials.generate_url')
                    <!-- End generate_url model -->
                </div>

                <div class="col-6 col-sm-6 col-md-6 d-flex justify-content-end">
                    <a href="{{ route('shorturls.download.csv') }}" class="btn btn-primary">
                        Download CSV
                    </a>
                </div>

                <div class="col-lg-12 col-md-12 ">
                    <div class="card black_white_gridient_card_main">
                        <div class="col-lg-12 col-md-12 ">


                            <p class="box-header mt-2 mb-2" style=""> <i class="fa fa-rupee"></i>Generated Short URLs</p>
                            <div class="table-responsive" style="border-radius: 0">
                                <table class="table table_s  table-bordered ">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Short URL</th>
                                            <th scope="col">Long URL</th>
                                            <th scope="col">Hits</th>
                                            <th scope="col">Users</th>
                                            <th scope="col">Created on</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($shortUrl as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a href="{{ url('/' . $record->short_code) }}" target="_blank">
                                                    {{ url('/' . $record->short_code) }}
                                                </a>
                                            </td>

                                            <td style="max-width: 300px; word-wrap: break-word; word-break: break-all;">
                                                {{ $record->original_url }}
                                            </td>
                                            <td>{{ $record->clicks }}</td>
                                            <td>
                                                {{ $userName[$record->created_by_id]->name ?? 'N/A' }}
                                            </td>

                                            <td>{{ $record->created_at }}</td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-12 col-md-12 ">&nbsp;</div>
            <div class="col-lg-12 col-md-12 ">&nbsp;</div>
            <div class="col-lg-12 col-md-12 ">&nbsp;</div>

            <div class="row">
                <div class="col-lg-6 col-md-6 ">
                </div>
                <div class="col-6 col-sm-6 col-md-6 d-flex justify-content-end">
                    @include('admin2.partials.insert_model')
                </div>
                <div class="col-lg-12 col-md-12 ">
                    <div class="card black_white_gridient_card_main">
                        <div class="col-lg-12 col-md-12 ">
                        <p class="text-danger">*By Default Invited Admin and Member Password will be - 12345678</p>
                            <p class="box-header mt-2 mb-2" style=""> <i class="fa fa-rupee"></i>Team Admin Table </p>
                            <div class="table-responsive" style="border-radius: 0">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                                @endif
                                <table class="table table_s  table-bordered ">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">User</th>
                                            <th scope="col">Total Generated URL,s</th>
                                            <th scope="col">Total URL Hits</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($admin as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record->name }}</td>
                                            <td>{{ $record->email }}</td>
                                            <td>{{ $record->created_users_count }}</td>
                                            <td>{{ $record->tot_generated_url }}</td>
                                            <td>{{ $record->tot_url_hits }}</td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>

                            <p class="box-header mt-2 mb-2" style=""> <i class="fa fa-rupee"></i>Team Member Table </p>
                            <div class="table-responsive" style="border-radius: 0">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                                @endif
                                <table class="table table_s  table-bordered ">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">User</th>
                                            <th scope="col">Total Generated URL,s</th>
                                            <th scope="col">Total URL Hits</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($member as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record->name }}</td>
                                            <td>{{ $record->email }}</td>
                                            <td>{{ $record->created_users_count ?? '0'  }}</td>
                                            <td>{{ $record->tot_generated_url }}</td>
                                            <td>{{ $record->tot_url_hits }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>

<!-- Add jQuery if not already included -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/1.6.0/tailwind.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>

@endsection