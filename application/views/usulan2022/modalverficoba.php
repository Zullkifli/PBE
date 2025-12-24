 echo '
                                                            <button type="button" class="btn btn-outline-success btn-xs waves-effect waves-themed" data-toggle="modal" data-target="#modal-verifikasi">Verifikasi</button>
                                                            <div class="modal fade" id="modal-verifikasi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-primary">
                                                                            <h5 class="modal-title" id="exampleModalLabel">Data Verifikasi Rincian</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <form action="' . site_url("usulan/verifikasi_rincian/" . $data->id) . '" method="POST" autocomplete="off">
                                                                            <div class="modal-body">
                                                                                <table class="table table-striped">
                                                                                 <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Status</th>
                                                                                        <td>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="status" id="" value="1" checked>
                                                                                                <label class="form-check-label" for="">
                                                                                                    Sedang Proses
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="status" id="" value="2">
                                                                                                <label class="form-check-label" for="">
                                                                                                    Verifikasi
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="status" id="" value="2">
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tolak
                                                                                                </label>
                                                                                            </div>

                                                                                            
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Surat Usulan</th>
                                                                                        <td>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="surat" id="" value="1" checked>
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="surat" id="" value="0">
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tidak Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <input type="text" class="form-control" name="catatan_surat" placeholder="Catatan Surat Usulan" value=""/>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">TOR</th>
                                                                                        <td>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="tor" id="" value="1" checked>
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="tor" id="" value="0">
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tidak Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <input type="text" class="form-control" name="catatan_tor" placeholder="Catatan TOR" value=""/>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">RAB</th>
                                                                                        <td>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="rab" id="" value="1" checked>
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="rab" id="" value="0">
                                                                                                <label class="form-check-label" for="">
                                                                                                    Tidak Tersedia
                                                                                                </label>
                                                                                            </div>
                                                                                            <input type="text" class="form-control" name="catatan_rab" placeholder="Catatan RAB" value=""/>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Data Dukung Lain yang Tersedia</th>
                                                                                        <td><input type="text" class="form-control" name="data_dukung" placeholder="Data Pendukung" value="" /></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Justifikasi Kebutuhan</th>
                                                                                        <td>
                                                                                            <div class="form-group">
                                                                                                <textarea class="form-control" name="justifikasi_kebutuhan" rows="5"></textarea>
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Rasionalisasi Volume</th>
                                                                                        <td><input type="number" class="form-control" name="rasionalisasi_volume" placeholder="Rasionalisasi Volume" value="" /></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th width="30%" style="vertical-align:middle;">Rasionalisasi Nilai Usulan</th>
                                                                                        <td><input type="number" class="form-control" name="rasionalisasi_nilai" placeholder="Rasionalisasi Nilai Usulan" value="" /></td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                                <button type="submit" class="btn btn-warning waves-effect waves-themed">Simpan</button> 
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        ';
                                                    echo ' ';