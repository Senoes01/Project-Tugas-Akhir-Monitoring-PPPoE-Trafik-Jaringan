<!DOCTYPE html>
<html lang="en">

@include('layouts.head_client')

<body class="bg-light">
	<div class="wrapper">
		<div class="main-header">
			<div class="logo-header" data-background-color="blue">
				<a href="#" class="logo">
					<img src="{{ asset('template-dashboard') }}/assets/img/mikrotik.png" style="width: 150px" alt="navbar brand" class="navbar-brand">
				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
					data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div>
			</div>
            	{{-- Start Navbar --}}
            	@include('layouts.navbar')
			<!-- End Navbar -->
		</div>

		<!-- Sidebar -->
		@include('layouts.sidebar_submenu')
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
                <div class="container mt-4">

					<div class="row g-4">
						{{-- Tambah Secret PPPoE --}}
						<div class="col-md-6">
							<div class="card shadow-lg border-0 rounded-3 h-100">
								<div class="card-header bg-primary text-white rounded-top">
									Tambah Secret PPPoE
								</div>
								<div class="card-body">
									<form action="{{ route('pppoe.client.store') }}" method="POST">
										@csrf
										<div class="mb-3">
											<label class="form-label fw-semibold" >Nama</label>
											<input type="text" name="name" class="form-control" placeholder="Masukkan nama client" required>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Password</label>
											<input type="text" name="password" class="form-control" placeholder="Masukkan password client" required>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Service</label>
											<select name="service" class="form-select" required>
												<option value="pppoe">PPPoE</option>
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Profile</label>
											<select name="profile" class="form-select" required>
												@foreach($pppoeProfil as $profile)
													<option value="{{ $profile['name'] }}">{{ $profile['name'] }}</option>
												@endforeach
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Local Address</label>
											<input type="text" name="local_address" class="form-control" placeholder="Contoh: 10.0.0.1" required>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Remote Address</label>
											<input type="text" name="remote_address" class="form-control" placeholder="Contoh: 10.0.0.2" required>
										</div>
										<div class="text-end">
											<button type="submit" class="btn btn-success px-4">Simpan</button>
										</div>
									</form>
								</div>
							</div>
						</div>

						{{-- Edit Client PPPoE --}}
						<div class="col-md-6">
							<div class="card shadow-lg border-0 rounded-3 h-100">
								<div class="card-header bg-primary text-white rounded-top">
									Edit Client PPPoE
								</div>
								<div class="card-body">
									<form action="{{ route('pppoe.client.simpan') }}" method="POST">
										@csrf
										<div class="mb-3">
											<label class="form-label fw-semibold">Pilih User</label>
											<select name="name" class="form-select" id="select-user" required>
												<option value="" disabled selected>-- Pilih user --</option>
												@foreach ($pppoeSecrets as $pengguna)
													<option value="{{ $pengguna['name'] }}">{{ $pengguna['name'] }}</option>
												@endforeach
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Password Baru</label>
											<input type="text" name="password" class="form-control" id="password" placeholder="Masukkan password baru">
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Service</label>
											<select name="service" class="form-select">
												@foreach ($services as $service)
													<option value="{{ $service }}">{{ strtoupper($service) }}</option>
												@endforeach
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Profil</label>
											<select name="profile" class="form-select" id="profile">
												<option value="">-- Pilih Profil --</option>
												@foreach ($pppoeProfil as $profil)
													<option value="{{ $profil['name'] }}">{{ $profil['name'] }}</option>
												@endforeach
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Local Address</label>
											<input type="text" name="local_address" class="form-control" id="local-address" placeholder="Local Address" required>
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Remote Address</label>
											<input type="text" name="remote_address" class="form-control" id="remote-address" placeholder="Remote Address" required>
										</div>
										<div class="text-end">
											<button type="submit" class="btn btn-warning px-4">Update</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div> <!-- end row -->

                </div>
            </div>

			<footer class="footer mt-4">
				<div class="container-fluid">
					<div class="copyright ml-auto">
						2025, made by <a href="https://www.instagram.com/senosatrio_05/">Seno Satrio Nugroho</a>
					</div>
				</div>
			</footer>
		</div>
        @include('layouts.custom-template')
	</div>
	@include('layouts.script')
</body>
</html>
