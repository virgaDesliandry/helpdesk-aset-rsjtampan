<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "riwayat_status".
 *
 * @property int $id
 * @property string $status
 * @property string|null $catatan
 * @property string $tanggal
 * @property int $id_laporan
 * @property int $id_user
 *
 * @property Laporan $laporan
 * @property User $user
 */
class riwayat_status extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_PENDING = 'Pending';
    const STATUS_PROSES = 'Proses';
    const STATUS_SELESAI = 'Selesai';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'riwayat_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['catatan'], 'default', 'value' => null],
            [['status', 'tanggal', 'id_laporan', 'id_user'], 'required'],
            [['status', 'catatan'], 'string'],
            [['tanggal'], 'safe'],
            [['id_laporan', 'id_user'], 'integer'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['id_laporan'], 'exist', 'skipOnError' => true, 'targetClass' => Laporan::class, 'targetAttribute' => ['id_laporan' => 'id']],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'status' => 'Status',
            'catatan' => 'Catatan',
            'tanggal' => 'Tanggal',
            'id_laporan' => 'Id Laporan',
            'id_user' => 'Id User',
        ];
    }

    /**
     * Gets query for [[Laporan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLaporan()
    {
        return $this->hasOne(Laporan::class, ['id' => 'id_laporan']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROSES => 'Proses',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isStatusProses()
    {
        return $this->status === self::STATUS_PROSES;
    }

    public function setStatusToProses()
    {
        $this->status = self::STATUS_PROSES;
    }

    /**
     * @return bool
     */
    public function isStatusSelesai()
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function setStatusToSelesai()
    {
        $this->status = self::STATUS_SELESAI;
    }
}
