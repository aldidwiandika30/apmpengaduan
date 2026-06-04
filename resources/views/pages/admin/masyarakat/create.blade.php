@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Add Data Masyarakat</h3>
                    <a href="/masyarakat" class="btn float-right btn-outline-warning btn-md">
                        <i class="fa fa-undo"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <form action="/masyarakat" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 col-sm-12">

                                <div class="form-group">
                                    <label for="textNik">NIK</label>
                                    <input type="text" name="textNik" id="textNik" class="form-control"
                                        placeholder="Contoh : 320717XXXXXXX">
                                </div>

                                <div class="form-group">
                                    <label for="textNama">Nama</label>
                                    <input type="text" name="textNama" id="textNama" class="form-control"
                                        placeholder="Nama Lengkap">
                                </div>

                                <div class="form-group">
                                    <label for="selectJenisKelamin">Jenis Kelamin</label>
                                    <select name="selectJenisKelamin" id="selectJenisKelamin" class="form-control">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="textNoTelepon">No Telepon</label>
                                    <input type="text" name="textNoTelepon" class="form-control" id="textNoTelepon">
                                </div>

                            </div>

                            <div class="col-md-6 col-sm-12">

                                <div class="form-group">
                                    <label for="textAlamat">Alamat</label>
                                    <textarea name="textAlamat" id="textAlamat" rows="1" class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="textEmail">Email</label>
                                    <input type="email" name="textEmail" class="form-control" id="textEmail">
                                </div>

                                <div class="form-group">
                                    <label for="textPassword">Password</label>
                                    <input type="password" name="textPassword" class="form-control" id="textPassword">
                                </div>

                            </div>

                            <div class="col-md-12 col-sm-12">
                                <button type="submit" class="btn btn-outline-primary btn-md float-right">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection