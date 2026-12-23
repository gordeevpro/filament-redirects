<?php

return [
    'navigation_label' => '重定向',
    'model_label' => '重定向规则',
    'empty_heading' => '暂无重定向规则',
    'empty_description' => '添加 301、302 或 410 规则，在网址变更时保留 SEO 权重。',
    'fields' => [
        'from' => '来源路径',
        'from_help' => '站点相对路径，例如 /old-page',
        'from_placeholder' => '/old-page',
        'to' => '目标路径或链接',
        'to_help' => '相对路径（/new-page）或完整链接（https://example.com）。',
        'to_placeholder' => '/new-page',
        'status_code' => 'HTTP 状态码',
        'hits' => '命中次数',
        'created_at' => '创建时间',
    ],
    'codes' => [
        301 => '301 永久重定向',
        302 => '302 临时重定向',
        410 => '410 已永久移除',
    ],
    'errors' => [
        'reserved' => '该路径为系统保留路径，无法配置重定向。',
        'taken' => '该来源路径的重定向规则已存在。',
        'target' => '目标地址必须以 / 或 https:// 开头。',
        'loop' => '来源路径与目标路径不能相同。',
    ],
];
