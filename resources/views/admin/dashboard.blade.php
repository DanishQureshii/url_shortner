@extends('layouts.admin')

@section('content')
<div class="" style="margin-left:100px;min-height: 290px;">

	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item active">Dashboard</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<div class="container-fluid">
		<div class="row border_bottom">
			<div class="col-6 col-sm-6 col-md-6">
				<h1 class="dashboard_main_headings mt-4">Admin List</h1>
			</div>
			<div class="col-6 col-sm-6 col-md-6 mt-4 d-flex justify-content-end">
				@include('admin.insert_model')
			</div>


			<div class="col-12 col-sm-6 col-md-12">
				@if ($errors->any())
				<div class="alert alert-danger">
					{{ $errors->first() }}
				</div>
				@endif
				<table class="table table-striped">
					<thead>
						<tr>
							<th scope="col">sr no.</th>
							<th scope="col">Admin Name</th>
							<th scope="col">User</th>
							<th scope="col">Total Generated URL,s</th>
							<th scope="col">Total URL Hits</th>
						</tr>
					</thead>
					<tbody>
						@foreach($Admin as $index => $admins)
						<tr>
							<th scope="row">{{ $index + 1 }}</th>
							<td>{{ $admins->name }}</td>
							<td>{{ $admins->created_admins_count }}</td>
							<td>{{ $admins->tot_generated_url }}</td>
							<td>{{ $admins->tot_url_hits }}</td>
						</tr>
						@endforeach

					</tbody>
				</table>
			</div>
			<p class="text-danger">*By Default Invited Admin Password will be - 12345678</p>
		</div>
	</div>
</div>
@endsection