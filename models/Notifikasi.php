<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "notifikasi".
 */
class Notifikasi extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'notifikasi';
    }

    public function rules()
    {
        return [
            [['id_user', 'judul', 'pesan'], 'required'],
            [['id_user', 'is_read'], 'integer'],
            [['pesan'], 'string'],
            [['created_at'], 'safe'],
            [['judul', 'url'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_user' => 'ID User',
            'judul' => 'Judul',
            'pesan' => 'Pesan',
            'url' => 'URL',
            'is_read' => 'Status Baca',
            'created_at' => 'Waktu',
        ];
    }

    // Relasi ke tabel User
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }

    // ==========================================================
    // FUNGSI CANGGIH UNTUK MEMBUAT NOTIFIKASI SECARA OTOMATIS
    // ==========================================================
    public static function create($id_user, $judul, $pesan, $url = null)
    {
        $notif = new self();
        $notif->id_user = $id_user;
        $notif->judul = $judul;
        $notif->pesan = $pesan;
        $notif->url = $url;
        $notif->is_read = 0; // 0 artinya belum dibaca
        $notif->created_at = date('Y-m-d H:i:s');
        return $notif->save();
    }
}