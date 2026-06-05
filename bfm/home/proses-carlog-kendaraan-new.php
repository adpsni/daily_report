<?php
header('Content-Type: application/json');
$response = [
    'inserted' => 0,
    'updated' => 0,
];
$conn_doc_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
$query_alokasi = mysqli_query($conn_doc_carlog, "SELECT traksi, no_io, alokasi from db_nama_kendaraan ");
$query_kendaraan = mysqli_query($conn_doc_carlog, "SELECT 
    a.id, 
    b.id AS id_ku,
    a.tgl_transaksi, 
    a.tgl, 
    a.traksi, 
    a.id_area,
    a.id_region,
    a.id_lokasi,
    a.gkp,
    a.kode,
    a.no_io, 
    a.nik,
    a.driver,
    a.jam_awal,
    a.jam_ahir,
    a.total_jam,
    a.dari,
    a.tujuan,
    a.hm_awal,
    a.hm_ahir,
    a.total_hm,
    a.keperluan,
    a.output,
    a.sat,
    a.blok,
    a.estate,
    a.divisi, 
    a.estate_ver,
    a.divisi_ver, 
    a.blok_ver,
    a.user, 
    a.foto_km,
    a.foto_output,
    a.id_foto_km,
    a.id_foto_output,
    a.keterangan,
    a.barcode,
    a.angkutan_utama,
    a.kend,
    a.status_driver,
    a.versi_apk
    FROM db_carlog_driver_v2 a
    LEFT JOIN db_carlog_driver b ON a.id=b.id
    WHERE a.to_post=''
");
if (mysqli_num_rows($query_kendaraan) > 0) {
    foreach ($query_kendaraan as $key => $row) {
        if ($row['id_ku'] == 0) {
            $divisi = ($row['divisi'] == 'KANTOR') ? '40' : $row['divisi'];
            $divisi_ver = ($row['divisi_ver'] == 'KANTOR') ? '' : $row['divisi_ver'];
            $send_data = mysqli_query($conn_doc_carlog, " INSERT INTO db_carlog_driver set 
                id='$row[id]', 
                tgl_transaksi='$row[tgl_transaksi]', 
                tgl='$row[tgl]', 
                traksi='$row[traksi]', 
                id_area='$row[id_area]', 
                id_region='$row[id_region]', 
                id_lokasi='$row[id_lokasi]', 
                gkp='$row[gkp]', 
                kode='$row[kode]', 
                no_io='$row[no_io]', 
                nik='$row[nik]', 
                driver='$row[driver]', 
                jam_awal='$row[jam_awal]', 
                jam_ahir='$row[jam_ahir]', 
                total_jam='$row[total_jam]', 
                dari='$row[dari]', 
                tujuan='$row[tujuan]', 
                hm_awal='$row[hm_awal]', 
                hm_ahir='$row[hm_ahir]', 
                total_hm='$row[total_hm]', 
                keperluan='$row[keperluan]', 
                output='$row[output]', 
                sat='$row[sat]', 
                blok='$row[blok]', 
                estate='$row[estate]', 
                divisi='$divisi', 
                estate_ver='$row[estate_ver]', 
                divisi_ver='$divisi_ver', 
                blok_ver='$row[blok_ver]', 
                user='$row[user]', 
                foto_km='$row[foto_km]', 
                foto_output='$row[foto_output]', 
                id_foto_km='$row[id_foto_km]', 
                id_foto_output='$row[id_foto_output]', 
                keterangan='$row[keterangan]',
                barcode='$row[barcode]', 
                angkutan_utama='$row[angkutan_utama]', 
                kend='$row[kend]', 
                status_driver='$row[status_driver]', 
                versi_apk='$row[versi_apk]'
            ");
            $update_data = mysqli_query($conn_doc_carlog, " UPDATE db_carlog_driver_v2 set to_post='1' where id='$row[id]' ");
            // var_dump('Kendaraan : ' . $row['tgl'] . ' => ' . $row['no_io'] . ' => ' . $row['nik'] . ' => ' . $row['driver'] . ' => ' . $row['keperluan'] .'['. $row['sat'] . ']' . ' => ' . number_format($row['output'],0 ,',', '.') );
            if ($send_data) {
                $response['inserted']++;
            }
            if ($update_data) {
                $response['updated']++;
            }
        }
    }
}

$query_alat_berat = mysqli_query($conn_doc_carlog, "SELECT
    a.id,
    b.id AS id_ku,
    a.tgl_transaksi,
    a.user,
    a.tgl,
    a.traksi,
    a.no_io,
    a.nik,
    a.driver,
    a.jam_awal,
    a.jam_ahir,
    a.total_jam,
    a.hm_awal,
    a.hm_ahir,
    a.total_hm,
    a.pekerja,
    a.no_spk,
    a.activity,
    a.detail_activity,
    a.keperluan,
    a.detail_keperluan,
    a.output,
    a.sat,
    a.id_lokasi,
    a.id_region,
    a.id_area,
    a.estate,
    a.divisi,
    a.blok,
    a.estate_ver,
    a.divisi_ver,
    a.blok_ver,
    a.status,
    a.inputan,
    a.service,
    a.hujan,
    a.comp_manual,
    a.ip_manual,
    a.foto_km,
    a.foto_output,
    a.id_foto_km,
    a.id_foto_output,
    a.keterangan,
    a.gps,
    a.apk_versi

    FROM db_carlog_alat_berat_v2 a
    LEFT JOIN db_carlog_alat_berat b ON a.id=b.id
    WHERE a.to_post=''
");
if (mysqli_num_rows($query_alat_berat) > 0) {
    foreach ($query_alat_berat as $key => $row) {
        if ($row['id_ku'] == 0) {
            $divisi = ($row['divisi'] == 'KANTOR') ? '40' : $row['divisi'];
            $divisi_ver = ($row['divisi_ver'] == 'KANTOR') ? '' : $row['divisi_ver'];
            $send_data = mysqli_query($conn_doc_carlog, " INSERT INTO db_carlog_alat_berat set 
                id='$row[id]', 
                tgl_transaksi='$row[tgl_transaksi]', 
                user='$row[user]', 
                tgl='$row[tgl]', 
                traksi='$row[traksi]', 
                no_io='$row[no_io]', 
                nik='$row[nik]', 
                driver='$row[driver]', 
                jam_awal='$row[jam_awal]', 
                jam_ahir='$row[jam_ahir]', 
                total_jam='$row[total_jam]', 
                hm_awal='$row[hm_awal]', 
                hm_ahir='$row[hm_ahir]', 
                total_hm='$row[total_hm]', 
                pekerja='$row[pekerja]', 
                no_spk='$row[no_spk]', 
                activity='$row[activity]', 
                detail_activity='$row[detail_activity]',
                keperluan='$row[keperluan]',
                detail_keperluan='$row[detail_keperluan]',
                output='$row[output]',
                sat='$row[sat]',
                id_lokasi='$row[id_lokasi]',
                id_region='$row[id_region]',
                id_area='$row[id_area]',
                estate='$row[estate]',
                divisi='$divisi',
                blok='$row[blok]',
                estate_ver='$row[estate_ver]',
                divisi_ver='$divisi_ver',
                blok_ver='$row[blok_ver]',
                status='$row[status]',
                inputan='$row[inputan]',
                service='$row[service]',
                hujan='$row[hujan]',
                comp_manual='$row[comp_manual]',
                ip_manual='$row[ip_manual]',
                foto_km='$row[foto_km]',
                foto_output='$row[foto_output]',
                id_foto_km='$row[id_foto_km]',
                id_foto_output='$row[id_foto_output]',
                keterangan='$row[keterangan]',
                gps='$row[gps]',
                apk_versi='$row[apk_versi]'
            ");
            $update_data = mysqli_query($conn_doc_carlog, " UPDATE db_carlog_alat_berat_v2 set to_post='1' where id='$row[id]' ");
            // var_dump('Alat Berat : ' . $row['tgl'] . ' => ' . $row['no_io'] . ' => ' . $row['nik'] . ' => ' . $row['driver'] . ' => ' . number_format($row['output'],0 ,',', '.') );
            if ($send_data) {
                $response['inserted']++;
            }
            if ($update_data) {
                $response['updated']++;
            }
        }
    }
}

// // ====================================================================================================== CARLOG MESIN
$query_mesin = mysqli_query($conn_doc_carlog, "SELECT
    a.id,
    b.id AS id_ku,
    a.tgl_transaksi,
    a.user,
    a.tgl,
    a.traksi,
    a.no_io,
    a.nik,
    a.driver,
    a.jam_awal,
    a.jam_ahir,
    a.total_jam,
    a.hm_awal,
    a.hm_ahir,
    a.total_hm,
    a.activity,
    a.id_lokasi,
    a.id_region,
    a.id_area,
    a.estate,
    a.divisi,
    a.estate_ver,
    a.divisi_ver,
    a.status,
    a.inputan,
    a.comp_manual,
    a.ip_manual,
    a.foto_output,
    a.id_foto_output,
    a.keterangan,
    a.gps,
    a.apk_versi

    FROM db_carlog_mesin_v2 a
    LEFT JOIN db_carlog_mesin b ON a.id=b.id
    WHERE a.to_post=''
");
if (mysqli_num_rows($query_mesin) > 0) {
    foreach ($query_mesin as $key => $row) {
        if ($row['id_ku'] == 0) {
            $divisi = ($row['divisi'] == 'KANTOR') ? '40' : $row['divisi'];
            $divisi_ver = ($row['divisi_ver'] == 'KANTOR') ? '' : $row['divisi_ver'];
            $send_data = mysqli_query($conn_doc_carlog, " INSERT INTO db_carlog_mesin set 
                id='$row[id]', 
                tgl_transaksi='$row[tgl_transaksi]', 
                user='$row[user]', 
                tgl='$row[tgl]', 
                traksi='$row[traksi]', 
                no_io='$row[no_io]', 
                nik='$row[nik]', 
                driver='$row[driver]', 
                jam_awal='$row[jam_awal]', 
                jam_ahir='$row[jam_ahir]', 
                total_jam='$row[total_jam]', 
                hm_awal='$row[hm_awal]', 
                hm_ahir='$row[hm_ahir]', 
                total_hm='$row[total_hm]', 
                activity='$row[activity]', 
                id_lokasi='$row[id_lokasi]',
                id_region='$row[id_region]',
                id_area='$row[id_area]',
                estate='$row[estate]',
                divisi='$divisi',
                estate_ver='$row[estate_ver]',
                divisi_ver='$divisi_ver',
                status='$row[status]',
                inputan='$row[inputan]',
                comp_manual='$row[comp_manual]',
                ip_manual='$row[ip_manual]',
                foto_output='$row[foto_output]',
                id_foto_output='$row[id_foto_output]',
                keterangan='$row[keterangan]',
                gps='$row[gps]',
                apk_versi='$row[apk_versi]'
            ");
            $update_data = mysqli_query($conn_doc_carlog, " UPDATE db_carlog_mesin_v2 set to_post='1' where id='$row[id]' ");
            // var_dump('Mesin Penunjang : ' . $row['tgl'] . ' => ' . $row['no_io'] . ' => ' . $row['nik']. $row['driver'] );
            if ($send_data) {
                $response['inserted']++;
            }
            if ($update_data) {
                $response['updated']++;
            }
        }
    }
}

// ====================================================================================================== ABSEN
$query_absen = mysqli_query($conn_doc_carlog, "SELECT
    a.id,
    b.id AS id_ku,
    a.tgl_transaksi,
    a.jam,
    a.status,
    a.alasan,
    a.start,
    a.end,
    a.durasi,
    a.nik,
    a.driver,
    a.role,
    a.no_io,
    a.lokasi_kerja,
    a.foto,
    a.id_foto,
    a.lokasi_foto,
    a.keterangan,
    a.traksi,
    a.ket_absen,
    a.jenis_absensi,
    a.apk_versi

    FROM db_absensi_v2 a
    LEFT JOIN db_absensi b ON a.id=b.id
    WHERE a.to_post=''
    GROUP by a.id ORDER by a.jam DESC
");
if (mysqli_num_rows($query_absen) > 0) {
    foreach ($query_absen as $key => $row) {
        if ($row['id_ku'] == 0) {
            $alokasi = '';
            foreach ($query_alokasi as $key2 => $x) {
                if ($x['no_io'] == $row['no_io']) {
                    $alokasi = $x['alokasi'];
                }
            }
            $ket_absen = ($row['status'] == 'Masuk' && ($row['jenis_absensi'] == 'Masuk' || $row['jenis_absensi'] == 'Pulang')) ? 'K' : $row['alasan'];
            $send_data = mysqli_query($conn_doc_carlog, " INSERT INTO db_absensi set 
                id='$row[id]', 
                tgl_transaksi='$row[tgl_transaksi]', 
                jam='$row[jam]', 
                status='$row[status]', 
                alasan='$row[alasan]', 
                start='$row[start]', 
                end='$row[end]', 
                durasi='$row[durasi]', 
                nik='$row[nik]', 
                driver='$row[driver]', 
                role='$row[role]', 
                no_io='$row[no_io]', 
                lokasi_kerja='$alokasi', 
                foto='$row[foto]', 
                id_foto='$row[id_foto]', 
                lokasi_foto='$row[lokasi_foto]',
                keterangan='$row[keterangan]',
                traksi='$row[traksi]',
                jenis_absensi='$row[jenis_absensi]',
                ket_absen='$ket_absen',
                apk_versi='$row[apk_versi]'
            ");
            $update_data = mysqli_query($conn_doc_carlog, " UPDATE db_absensi_v2 set to_post='1' where id='$row[id]' ");
            // var_dump('Absensi : ' . $row['tgl_transaksi'] . ' => ' . $row['no_io'] . ' => ' . $row['nik'].  ' => ' . $row['driver'] );
            if ($send_data) {
                $response['inserted']++;
            }
            if ($update_data) {
                $response['updated']++;
            }
        }
    }
}

// ====================================================================================================== REQUEST FUEL
$conn_kalibrasi_unit = mysqli_connect('localhost', 'root', '', 'kalibrasi_unit');
$query_fuel = mysqli_query($conn_kalibrasi_unit, "SELECT
    a.ID,
    b.ID AS id_ku,
    a.USER_ID,
    a.DATE_CREATE,
    a.DATE,
    a.CODE_IO,
    a.CODE_GROUP,
    a.CODE_NIK,
    a.CODE_DRIVER,
    a.CODE_REGION,
    a.CODE_TRAKSI,
    a.CODE_ESTATE,
    a.FIRST_HM,
    a.LAST_HM,
    a.FUEL_REQUEST,
    a.FOTO_KM,
    a.ID_FOTO_KM,
    a.REMARKS,
    a.APK_VERSI,
    a.GPS
    FROM db_request_fuel_v2 a
    LEFT JOIN db_request_fuel b ON a.ID=b.ID
    WHERE a.to_post=''
");
if (mysqli_num_rows($query_fuel) > 0) {
    foreach ($query_fuel as $key => $row) {
        if ($row['id_ku'] == 0) {
            $send_data = mysqli_query($conn_kalibrasi_unit, " INSERT INTO db_request_fuel set 
                ID='$row[ID]', 
                USER_ID='$row[USER_ID]', 
                DATE_CREATE='$row[DATE_CREATE]', 
                DATE='$row[DATE]', 
                CODE_IO='$row[CODE_IO]', 
                CODE_GROUP='$row[CODE_GROUP]', 
                CODE_NIK='$row[CODE_NIK]', 
                CODE_DRIVER='$row[CODE_DRIVER]', 
                CODE_REGION='$row[CODE_REGION]', 
                CODE_TRAKSI='$row[CODE_TRAKSI]', 
                CODE_ESTATE='$row[CODE_ESTATE]', 
                FIRST_HM='$row[FIRST_HM]', 
                LAST_HM='$row[LAST_HM]', 
                FUEL_REQUEST='$row[FUEL_REQUEST]', 
                FOTO_KM='$row[FOTO_KM]',
                ID_FOTO_KM='$row[ID_FOTO_KM]', 
                REMARKS='$row[REMARKS]', 
                APK_VERSI='$row[APK_VERSI]', 
                GPS='$row[GPS]'
            ");
            $update_data = mysqli_query($conn_kalibrasi_unit, " UPDATE db_request_fuel_v2 set to_post='1' where id='$row[ID]' ");
            // var_dump('Fuel : ' . $row['DATE'] . ' => ' . $row['CODE_IO'] . ' => ' . $row['CODE_NIK'] . ' => ' . $row['CODE_DRIVER'] . ' => ' . number_format($row['FUEL_REQUEST'],0 ,',', '.') );
            if ($send_data) {
                $response['inserted']++;
            }
            if ($update_data) {
                $response['updated']++;
            }
        }
    }
}
echo json_encode($response);
