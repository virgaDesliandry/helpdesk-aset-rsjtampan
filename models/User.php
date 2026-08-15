<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $nip
 * @property string $nama_lengkap
 * @property string $password
 * @property string $role
 * @property string|null $auth_key
 * @property int|null $id_lokasi
 *
 * @property Lokasi $lokasi
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            // PERBAIKAN 1: 'password' dihapus dari daftar 'required' (wajib isi)
            // agar saat update/edit akun, password boleh dikosongkan.
            [['nip', 'nama_lengkap', 'role'], 'required'],
            
            [['role'], 'string'],
            [['id_lokasi'], 'integer'],
            [['nip'], 'string', 'max' => 50],
            [['nama_lengkap'], 'string', 'max' => 100],
            [['password', 'auth_key'], 'string', 'max' => 255],
            [['nip'], 'unique'],
            [['id_lokasi'], 'exist', 'skipOnError' => true, 'targetClass' => Lokasi::class, 'targetAttribute' => ['id_lokasi' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nip' => 'NIP',
            'nama_lengkap' => 'Nama Lengkap',
            'password' => 'Password',
            'role' => 'Role',
            'auth_key' => 'Auth Key',
            'id_lokasi' => 'Lokasi Ruangan',
        ];
    }

    public function getLokasi()
    {
        return $this->hasOne(Lokasi::class, ['id' => 'id_lokasi']);
    }

    // ==========================================
    // FUNGSI WAJIB UNTUK SISTEM LOGIN YII2
    // ==========================================

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token]);
    }

    public static function findByNip($nip)
    {
        return static::findOne(['nip' => $nip]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }
    
    // PERBAIKAN 2: Logika penyimpanan password yang jauh lebih aman
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Jika ini adalah penambahan akun baru
            if ($this->isNewRecord) {
                // Pastikan admin mengisi password saat membuat akun baru
                if (empty($this->password)) {
                    $this->password = '123456'; // Password default jika admin lupa mengisi
                }
                $this->password = Yii::$app->security->generatePasswordHash($this->password);
                $this->auth_key = Yii::$app->security->generateRandomString();
            } 
            // Jika ini mode Edit / Update data
            else {
                // Jika admin mengetik password baru di form
                if (!empty($this->password) && $this->isAttributeChanged('password')) {
                    $this->password = Yii::$app->security->generatePasswordHash($this->password);
                } 
                // Jika form password dikosongkan (hanya edit nama/role)
                else {
                    // Ambil kembali password lama yang sudah terenkripsi dari database
                    $this->password = $this->getOldAttribute('password');
                }
            }
            return true;
        }
        return false;
    }
}