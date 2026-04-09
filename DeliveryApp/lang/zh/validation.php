<?php

return [
    'accepted' => ':attribute 字段必须被接受。',
    'accepted_if' => '当 :other 为 :value 时，:attribute 字段必须被接受。',
    'active_url' => ':attribute 字段必须是有效的 URL。',
    'after' => ':attribute 字段必须是 :date 之后的日期。',
    'after_or_equal' => ':attribute 字段必须是 :date 或之后的日期。',
    'alpha' => ':attribute 字段只能包含字母。',
    'alpha_dash' => ':attribute 字段只能包含字母、数字、破折号和下划线。',
    'alpha_num' => ':attribute 字段只能包含字母和数字。',
    'array' => ':attribute 字段必须是数组。',
    'boolean' => ':attribute 字段必须为 true 或 false。',
    'confirmed' => ':attribute 字段确认不匹配。',
    'current_password' => '密码不正确。',
    'date' => ':attribute 字段必须是有效的日期。',
    'email' => ':attribute 字段必须是有效的电子邮件地址。',
    'exists' => '所选的 :attribute 无效。',
    'file' => ':attribute 字段必须是文件。',
    'filled' => ':attribute 字段必须有值。',
    'image' => ':attribute 字段必须是图片。',
    'in' => '所选的 :attribute 无效。',
    'integer' => ':attribute 字段必须是整数。',
    'max' => [
        'array' => ':attribute 字段不得超过 :max 项。',
        'file' => ':attribute 字段不得大于 :max 千字节。',
        'numeric' => ':attribute 字段不得大于 :max。',
        'string' => ':attribute 字段不得超过 :max 个字符。',
    ],
    'min' => [
        'array' => ':attribute 字段至少有 :min 项。',
        'file' => ':attribute 字段至少为 :min 千字节。',
        'numeric' => ':attribute 字段至少为 :min。',
        'string' => ':attribute 字段至少为 :min 个字符。',
    ],
    'not_in' => '所选的 :attribute 无效。',
    'numeric' => ':attribute 字段必须是数字。',
    'required' => ':attribute 字段是必填的。',
    'same' => ':attribute 字段必须与 :other 匹配。',
    'size' => [
        'array' => ':attribute 字段必须包含 :size 项。',
        'file' => ':attribute 字段必须为 :size 千字节。',
        'numeric' => ':attribute 字段必须为 :size。',
        'string' => ':attribute 字段必须为 :size 个字符。',
    ],
    'string' => ':attribute 字段必须是字符串。',
    'unique' => ':attribute 已被使用。',
    'url' => ':attribute 字段必须是有效的 URL。',

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    'attributes' => [],
];
