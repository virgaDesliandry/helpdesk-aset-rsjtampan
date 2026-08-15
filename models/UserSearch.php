<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

class UserSearch extends User
{
    // Variabel penampung teks pencarian NIP / Nama
    public $globalSearch;

    public function rules()
    {
        return [
            [['id', 'id_lokasi'], 'integer'],
            // Daftarkan globalSearch agar dikenali
            [['nip', 'password', 'nama_lengkap', 'role', 'globalSearch'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = User::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]], // Urutkan dari yang terbaru
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // 1. Filter berdasarkan Role (Hak Akses)
        $query->andFilterWhere(['role' => $this->role]);

        // 2. Pencarian NIP dan Nama Lengkap menggunakan globalSearch
        if (!empty($this->globalSearch)) {
            $query->andFilterWhere(['or',
                ['like', 'nip', $this->globalSearch],
                ['like', 'nama_lengkap', $this->globalSearch],
            ]);
        }

        return $dataProvider;
    }
}