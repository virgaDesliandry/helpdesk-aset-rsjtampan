<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "laporan".
 */
class Laporan extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'laporan';
    }

    public function rules()
    {
        return [
            // PERBAIKAN UTAMA: id_inventaris dihapus dari baris ini, diganti dengan nama_barang
            [['id_lokasi', 'nama_barang', 'keluhan'], 'required', 'message' => '{attribute} tidak boleh kosong.'],
            
            // TAMBAHAN: Masukkan 'feedback' ke dalam tipe string
            [['keluhan', 'catatan_perbaikan', 'status', 'nama_barang', 'feedback'], 'string'],
            
            // TAMBAHAN: Masukkan 'rating' ke dalam tipe integer
            [['id_lokasi', 'id_pelapor', 'id_teknisi', 'id_inventaris', 'rating'], 'integer'],
            
            [['tanggal_lapor'], 'safe'],
            
            // PERBAIKAN NOTIFIKASI TIDAK VALID: Menambahkan batas ukuran file dan pesan error kustom
            [['foto_bukti'], 'file', 
                'skipOnEmpty' => true, 
                'extensions' => 'png, jpg, jpeg',
                'maxSize' => 1024 * 1024 * 2, // Batas maksimal 2 MB
                'tooBig' => 'TIDAK VALID! Ukuran foto terlalu besar (Maksimal 2 MB).' // Pesan notifikasi error
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_pelapor' => 'Pelapor',
            'id_teknisi' => 'Teknisi',
            'id_lokasi' => 'Lokasi Ruangan',
            'id_inventaris' => 'Inventaris',
            'nama_barang' => 'Perangkat Bermasalah',
            'keluhan' => 'Detail Keluhan',
            'foto_bukti' => 'Foto Bukti',
            'status' => 'Status',
            'catatan_perbaikan' => 'Catatan Perbaikan',
            'tanggal_lapor' => 'Tanggal Lapor',
            'rating' => 'Penilaian (Bintang)',
            'feedback' => 'Ulasan / Komentar',
        ];
    }

    // Relasi ke tabel User (Pelapor)
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id_pelapor']);
    }

    // Relasi ke tabel User (Teknisi)
    public function getTeknisi()
    {
        return $this->hasOne(User::class, ['id' => 'id_teknisi']);
    }

    // Relasi ke tabel Lokasi
    public function getLokasi()
    {
        return $this->hasOne(Lokasi::class, ['id' => 'id_lokasi']);
    }
    
    /**
     * Mengambil rata-rata rating dan jumlah feedback teknisi
     */
    public static function getRatingTeknisi($idTeknisi)
    {
        return self::find()
            ->where(['id_teknisi' => $idTeknisi, 'status' => 'Selesai'])
            ->andWhere(['not', ['rating' => null]])
            ->select(['AVG(rating) as avg_rating', 'COUNT(rating) as total_feedback'])
            ->asArray()
            ->one();
    }

    /**
     * Mengambil daftar ulasan/feedback teknisi
     */
    public static function getFeedbackList($idTeknisi)
    {
        return self::find()
            ->where(['id_teknisi' => $idTeknisi, 'status' => 'Selesai'])
            ->andWhere(['not', ['feedback' => null]])
            ->orderBy(['tanggal_lapor' => SORT_DESC]) 
            ->all();
    }
}