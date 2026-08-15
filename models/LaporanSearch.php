<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Laporan;

class LaporanSearch extends Laporan
{
    public function rules()
    {
        return [
            // Tambahan rating agar sinkron dengan model Laporan
            [['id', 'id_pelapor', 'id_teknisi', 'id_lokasi', 'rating'], 'integer'],
            
            // nama_barang, catatan_perbaikan, dan feedback dimasukkan ke dalam daftar string yang bisa dicari
            [['keluhan', 'nama_barang', 'foto_bukti', 'status', 'tanggal_lapor', 'foto_perbaikan', 'catatan_perbaikan', 'tanggal_selesai', 'feedback'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Laporan::find();

        // ==========================================================
        // FILTER VISIBILITAS DATA BERDASARKAN ROLE USER YANG LOGIN
        // ==========================================================
        $user = Yii::$app->user->identity;
        $role = strtolower($user->role ?? '');

        if (in_array($role, ['pegawai', 'pelapor'])) {
            // 1. Pelapor HANYA melihat riwayat laporannya sendiri
            $query->andWhere(['id_pelapor' => $user->id]);
            
        } elseif ($role === 'teknisi') {
            // 2. Teknisi HANYA melihat tugas yang sudah 'diberikan' kepadanya oleh Admin.
            // (Tiket baru yang belum ditugaskan oleh Admin otomatis tidak akan muncul di sini)
            $query->andWhere(['id_teknisi' => $user->id]);
        }
        // 3. Admin & Kepala Bagian tidak dibatasi (Bisa melihat semua tiket laporan di RSJ)
        // ==========================================================

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['tanggal_lapor' => SORT_DESC]], // Laporan terbaru tampil paling atas
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'tanggal_lapor' => $this->tanggal_lapor,
            'tanggal_selesai' => $this->tanggal_selesai,
            'id_pelapor' => $this->id_pelapor,
            'id_teknisi' => $this->id_teknisi,
            'id_lokasi' => $this->id_lokasi,
            'rating' => $this->rating,
        ]);

        // Logika pencarian kata kunci
        $query->andFilterWhere(['like', 'keluhan', $this->keluhan])
              ->andFilterWhere(['like', 'nama_barang', $this->nama_barang])
              ->andFilterWhere(['like', 'status', $this->status])
              ->andFilterWhere(['like', 'catatan_perbaikan', $this->catatan_perbaikan])
              ->andFilterWhere(['like', 'feedback', $this->feedback]);

        return $dataProvider;
    }
}