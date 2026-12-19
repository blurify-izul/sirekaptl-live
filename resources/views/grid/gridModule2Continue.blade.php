<style>
    .data-table td,
    .data-table th {
        vertical-align: top;
    }
</style>

<div class="card-body">
    <div class="table-responsive-sm">
        <table class="table mb-0 table-bordered data-table">
            <thead class="thead-light">
                <tr>
                    <th>Nomor LHP</th>
                    <th>Judul LHP</th>
                    <th>Temuan &amp; Rekomendasi</th>
                    <th>Satker / Unor</th>
                    <th>Uraian TL</th>
                    <th>Nilai Rekomendasi</th>
                    <th>Nilai TL</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @php
                //dd($data);
                @endphp
                @foreach($data as $row)
                <tr>
                    {{-- Nomor LHP --}}
                    <td>
                        <strong>Nomor LHP:</strong><br>
                        {{ optional($row->lhp)->nomor_lhp }}

                        <br>
                        <strong>Nomor Reff. IDT:</strong><br>
                        {{ optional(optional($row->rekomendasi_satker)->rekomendasi)->no_reff_idt }}

                        <br>
                        <strong>Nomor Reff. LHP:</strong><br>
                        {{ optional(optional($row->rekomendasi_satker)->rekomendasi)->no_reff_lhp }}
                    </td>

                    {{-- Judul LHP --}}
                    <td>
                        {{ optional($row->lhp)->description }}
                    </td>

                    {{-- Temuan & Rekomendasi --}}
                    <td>
                        <strong>Temuan:</strong><br>
                        {{ optional(optional(optional($row->rekomendasi_satker)->rekomendasi)->temuan)->temuan }}

                        <br>
                        <strong>Rekomendasi:</strong><br>
                        {{ optional(optional($row->rekomendasi_satker)->rekomendasi)->rekomendasi }}
                    </td>


                    {{-- Satker / Unor --}}
                    <td>
                        <strong>Satker:</strong><br>
                        {{ optional(optional($row->rekomendasi_satker)->satker)->kode }}
                        -
                        {{ optional(optional($row->rekomendasi_satker)->satker)->nama }}

                        <br>
                        <strong>Unor:</strong><br>
                        @php
                        $unit = optional($row->rekomendasi_satker->satker)->unor;
                    @endphp
                    {{ trim($unit->nama ?? '') ?: (trim($unit->singkatan ?? '') ?: 'UNOR belum terpetakan') }}
                    </td>

                    {{-- Uraian TL --}}
                    <td>
                        {{ trim($row->uraian_tl ?? '') === '#Uraian dari ETL Data proses' ? '—' : $row->uraian_tl }}
                    </td>

                    

                    {{-- Nilai Rekomendasi --}}
                    <td class="text-end text-nowrap">
                        Rp.{{ number_format($row->rekomendasi_satker->nilai_rekomendasi_idr, 2, '.', ',') }}
                        <br>

                        USD
                        {{ number_format($row->rekomendasi_satker->nilai_rekomendasi_usd, 2, '.', ',') }}
                        <br>

                        EUR
                        {{ number_format($row->rekomendasi_satker->nilai_rekomendasi_eu, 2, '.', ',') }}
                        <br>

                        KRW. {{ number_format($row->rekomendasi_satker->nilai_rekomendasi_krw, 2, '.', ',') }}
                    </td>


                    {{-- Nilai TL --}}
                    <td class="text-end text-nowrap">
                        Rp.{{ number_format($row->rekomendasi_satker->setoran_sum_nilai_tl_idr ?? 0, 2, ',', '.') }}
                        <br>

                        USD
                        {{ number_format($row->rekomendasi_satker->setoran_sum_nilai_tl_usd ?? 0, 2, ',', '.') }}
                        <br>

                        EUR
                        {{ number_format($row->rekomendasi_satker->setoran_sum_nilai_tl_eu ?? 0, 2, ',', '.') }}
                        <br>

                        KRW. {{ number_format($row->rekomendasi_satker->setoran_sum_nilai_tl_krw ?? 0, 2, ',', '.') }}
                    </td>


                    {{-- Action --}}
                    <td>
                        @if(session('user')->access_type !== "full")
                            <i class="las la-ellipsis-v font-24 text-muted disabled"></i>
                        @else
                            <div class="float-end">
                                <div class="dropdown d-inline-block">
                                    <a class="dropdown-toggle"
                                       data-bs-toggle="dropdown"
                                       href="#"
                                       role="button">
                                        <i class="las la-ellipsis-v font-24 text-muted"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item"
                                           href="javascript:permohonan('{{ $row->rekomendasi_satker->id_rekomendasi }}', '{{ $row->rekomendasi_satker->id_satker }}')">
                                            <i class="ti ti-checkbox"></i>
                                            Update Status TL
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function permohonan(id_rekomendasi, id_satker)
{
    popUp(site_url + "/update-siptl-form/" + id_rekomendasi + '/' +id_satker);
}

function deleteThis(id)
{
    showNotif("warning", "Masih pengerjaan");
}

$(document).ready(function() {

    $('.data-table').DataTable({
        processing: true,
        serverSide: false,

        dom: 'Blfrtip',

        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel"
        }],

        order: [[0, "asc"]],

        pageLength: 10,

        aLengthMenu: [
            [10, 100, 200, -1],
            [10, 100, 200, "All"]
        ]
    });

});
</script>
