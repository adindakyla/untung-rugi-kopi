<?php

return [
    'required' => ':attribute wajib diisi.',
    'unique' => ':attribute sudah ada.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus angka bulat.',
    'gt' => ['numeric' => ':attribute harus lebih dari :value.'],
    'min' => ['numeric' => ':attribute minimal :min.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
    'date_format' => ':attribute tidak valid.',
    'before_or_equal' => ':attribute tidak boleh di masa depan.',
    'exists' => ':attribute tidak valid.',
    'attributes' => [
        'name' => 'Nama', 'price' => 'Harga jual', 'qty' => 'Jumlah', 'total_price' => 'Total harga',
        'date' => 'Tanggal', 'cups' => 'Jumlah gelas', 'input_qty' => 'Berat awal', 'output_qty' => 'Berat hasil',
        'ingredient_id' => 'Bahan', 'source_id' => 'Bahan asal', 'result_id' => 'Bahan hasil', 'menu_id' => 'Menu',
    ],
];