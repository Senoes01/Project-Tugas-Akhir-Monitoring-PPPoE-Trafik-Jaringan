<!DOCTYPE html>
<html lang="en">

@include('layouts.head_profil')

<body>
	<div class="wrapper">
		<div class="main-header">
			<div class="logo-header" data-background-color="blue">
				<a href="#" class="logo">
					<img src="{{ asset('template-dashboard') }}/assets/img/mikrotik.png" style="width: 150px" alt="navbar brand" class="navbar-brand">
				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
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
                <div class="container mt-5">
                    <div class="card shadow-sm">
                        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: blue">
                            <strong>Tambah Profil PPPoE</strong>
                        </div>
                        <div class="card-body bg-light">
                            <form method="POST" action="{{ route('pppoe.profil.store') }}">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-md-4 mb-2">
                                        <input type="text" name="name" class="form-control" placeholder="Masukkan Nama">
                                    </div>
                                    {{-- Local Address --}}
                                    <div class="col-md-4 mb-2">
                                        <select name="local_address_select" class="form-select mb-2" id="select-local" onchange="toggleLocalInput(this)">
                                            <option value="" class="font-weight-bold">Local Address</option>
                                            @foreach($pppoePool as $pool)
                                                <option value="{{ $pool['name'] }}">{{ $pool['name'] }} ({{ $pool['ranges'] }})</option>
                                            @endforeach
                                            <option value="manual">-- Isi manual --</option>
                                        </select>
                                        <!-- Input manual -->
                                        <input type="text" name="local_address_manual" class="form-control" id="manual-local"
                                            placeholder="Masukkan Local Address" style="display: none;">
                                    </div>
                                    {{-- Remote Address --}}
                                    <div class="col-md-4 mb-2">
                                        <select name="remote_address_select" class="form-select mb-2" id="select-remote" onchange="toggleRemoteInput(this)">
                                            <option value="" class="font-weight-bold">Remote Address</option>
                                            @foreach($pppoePool as $pool)
                                                <option value="{{ $pool['name'] }}">{{ $pool['name'] }} ({{ $pool['ranges'] }})</option>
                                            @endforeach
                                            <option value="manual">-- Isi manual --</option>
                                        </select>
                                        <!-- Input manual -->
                                        <input type="text" name="remote_address_manual" class="form-control" id="manual-remote"
                                            placeholder="Masukkan Remote Address" style="display: none;">
                                    </div>
                                    {{-- Rate Limit --}}
                                    <div class="col-md-4 mb-2">
                                        <input type="text" name="rate_limit" class="form-control" placeholder="Limit (tx/rx)">
                                    </div>
                                    {{-- only one --}}
                                    <div class="col-md-4 mb-2">
                                        <select name="only_one" class="form-select">
                                            <option value="" disabled selected>Only One</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                            <option value="default">Default</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="container mt-5">
                    <div class="card shadow-sm">
                        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: blue">
                            <strong>Edit Profil PPPoE</strong>
                        </div>
                        <div class="card-body bg-light">
                            <form action="{{ route('pppoe.profil.simpan') }}" method="POST">
                                @csrf
                                <div class="row mb-3">
                                    <!-- Pilihan user -->
                                    <div class="col-md-4 mb-3">
                                        <select name="name" class="form-select" id="select-user">
                                            <option value="" class="font-weight-bold">Pilih Profile</option>
                                            @foreach ($pppoeProfil as $user)
                                                <option value="{{ $user['name'] }}">{{ $user['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Local Address -->
                                    <div class="col-md-4 mb-3">
                                        <input type="text" name="local_address" class="form-control" id="local-address" placeholder="Local Address">
                                    </div>
                                    <!-- Remote Address -->
                                    <div class="col-md-4 mb-3">
                                        <input type="text" name="remote_address" class="form-control" id="remote-address" placeholder="Remote Address">
                                    </div>
                                    <!-- Limit -->
                                    <div class="col-md-4 mb-2">
                                        <select class="form-select" id="select-limit" name="rate_limit" onchange="toggleManualInput(this)">
                                            <option value="">Pilih Rate Limit</option>
                                            <option value="1M/1M">1M/1M</option>
                                            <option value="3M/3M">3M/3M</option>
                                            <option value="5M/5M">5M/5M</option>
                                            <option value="8M/8M">8M/8M</option>
                                            <option value="10M/10M">10M/10M</option>
                                            <option value="15M/15M">15M/15M</option>
                                            <option value="manual">-- Isi manual --</option>
                                        </select>
                                        <input type="text" id="manual-limit"
                                            class="form-control mt-2"
                                            placeholder="Contoh: 15M/15M"
                                            style="display:none;">
                                    </div>
                                    {{-- Only one --}}
                                    <div class="col-md-4 mb-2">
                                        <select name="only_one" class="form-select">
                                            <option value="" disabled selected>Only One</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                            <option value="default">Default</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
			<footer class="footer">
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


