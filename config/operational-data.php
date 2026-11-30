<?php

return [
    'currency' => env('OPERATIONAL_CURRENCY', 'USD'),
    'email' => [
        'info' => [
            'link' => env('OPERATIONAL_DATA_EMAIL_INFO_LINK', 'mailto:info@santronicscr.com'),
            'text' => env('OPERATIONAL_DATA_EMAIL_INFO_TEXT', 'info@santronicscr.com'),
        ],
        'project' => [
            'link' => env('OPERATIONAL_DATA_EMAIL_PROJECT_LINK', 'mailto:khessels@santronicscr.com'),
            'text' => env('OPERATIONAL_DATA_EMAIL_PROJECT_TEXT', 'khessels@santronicscr.com'),
        ],
        'sale-notification' => [
            'link' => env('OPERATIONAL_DATA_EMAIL_SALE_NOTIFICATION_LINK', 'mailto:khessels@santronicscr.com'),
            'text' => env('OPERATIONAL_DATA_EMAIL_SALE_NOTIFICATION_TEXT', 'khessels@santronicscr.com'),
        ],                
    ],
    'phone' => [
        'en' => [
            'whatsapp' => [
                'link' => env('OPERATIONAL_DATA_WHATSAPP_LINK_ENGLISH', 'https://wa.me/50661073424:?text=question:'),
                'text' => env('OPERATIONAL_DATA_WHATSAPP_TEXT_ENGLISH', 'WhatsApp'),
            ],
            'phone' => [
                'link' => env('OPERATIONAL_DATA_PHONE_LINK_ENGLISH', 'tel:+50661073424'),
                'text' => env('OPERATIONAL_DATA_PHONE_ENGLISH', '+506 6107 3424')
            ]
        ],   
        'es' => [
            'whatsapp' => [
                'link' => 'https://wa.me/50661073424:?text=question:',
                'text' => 'WhatsApp'
            ],
            'phone' => [
                'link' => env('OPERATIONAL_DATA_PHONE_LINK_ENGLISH', 'https://wa.me/50661073424:?text=question:'),
                'text' => env('OPERATIONAL_DATA_PHONE_ENGLISH', '+506 6107 3424')
            ]
        ], 
        'ch' => [
            'whatsapp' => [
                'link' => 'https://wa.me/50661073424:?text=question:',
                'text' => 'WhatsApp'
            ],
            'phone' => [
                'link' => env('OPERATIONAL_DATA_PHONE_LINK_ENGLISH', 'https://wa.me/50661073424:?text=question:'),
                'text' => env('OPERATIONAL_DATA_PHONE_ENGLISH', '+506 6107 3424')
            ]
        ],                        
    ],    
    'links' => [
        'en' => [
            'facebook' => [
                'link' =>'https://www.facebook.com/santronicscr',
                'text' => 'Facebook',
            ],
        ],
        'es' => [
            'facebook' => [
                'link' =>'https://www.facebook.com/santronicscr',
                'text' => 'Facebook',
            ],
        ],
        'ch' => [
            'facebook' => [
                'link' =>'https://www.facebook.com/santronicscr',
                'text' => 'Facebook',
            ],
        ],
    ],    
    'sinpe' => [
        'active' => env('OPERATIONAL_SINPE_ACTIVE', false),
        'phone' => env('OPERATIONAL_SINPE_PHONE', ''),
        'token' => env('OPERATIONAL_SINPE_TOKEN', ''),
        'contact_label' => [
            'en' => 'SINPE phone number',
            'es' => 'Número de teléfono SINPE',
            'ch' => 'SINPE 电话号码',
        ],
        'content' => [
            'en' => [['name' => 'SINPE Mobile'], ['description' => 'Pay by SINPE Mobile transfer.']],
            'es' => [['name' => 'SINPE Móvil'], ['description' => 'Pague mediante transferencia SINPE Móvil.']],
            'ch' => [['name' => 'SINPE 转账'], ['description' => '使用 SINPE Mobile 转账付款。']],
        ],
        'verification_notice' => [
            'en' => 'SINPE payments require verification, which typically takes about one hour.',
            'es' => 'Los pagos por SINPE requieren verificación, que normalmente tarda alrededor de una hora.',
            'ch' => 'SINPE 付款需要验证，通常约需一小时。',
        ],
    ],
    'paypal' => [
        'active' => env('OPERATIONAL_PAYPAL_ACTIVE', false),
        'email' => env('OPERATIONAL_PAYPAL_EMAIL', ''),
        'token' => env('OPERATIONAL_PAYPAL_TOKEN', ''),
        'contact_label' => [
            'en' => 'PayPal account',
            'es' => 'Cuenta de PayPal',
            'ch' => 'PayPal 账户',
        ],
        'content' => [
            'en' => [['name' => 'PayPal'], ['description' => 'Pay using PayPal.']],
            'es' => [['name' => 'PayPal'], ['description' => 'Pague con PayPal.']],
            'ch' => [['name' => 'PayPal'], ['description' => '使用 PayPal 付款。']],
        ],
    ],
    'bank' => [
        'active' => env('OPERATIONAL_BANK_ACTIVE', false),
        'bank_name' => env('OPERATIONAL_BANK_NAME', ''),
        'account_holder' => env('OPERATIONAL_BANK_ACCOUNT_HOLDER', ''),
        'account_number' => env('OPERATIONAL_BANK_ACCOUNT_NUMBER', ''),
        'iban' => env('OPERATIONAL_BANK_IBAN', ''),
        'swift_bic' => env('OPERATIONAL_BANK_SWIFT_BIC', ''),
        'instructions' => [
            'en' => env('OPERATIONAL_BANK_INSTRUCTIONS', 'Include your order or cart name as the transfer reference.'),
            'es' => env('OPERATIONAL_BANK_INSTRUCTIONS_ES', 'Incluya el nombre de su pedido o carrito como referencia de la transferencia.'),
            'ch' => env('OPERATIONAL_BANK_INSTRUCTIONS_CH', '请在转账附言中注明订单或购物车名称。'),
        ],
        'content' => [
            'en' => [['name' => 'Bank transfer'], ['description' => 'Pay directly to our bank account.']],
            'es' => [['name' => 'Transferencia bancaria'], ['description' => 'Pague directamente a nuestra cuenta bancaria.']],
            'ch' => [['name' => '银行转账'], ['description' => '直接转账至我们的银行账户。']],
        ],
        'field_labels' => [
            'en' => ['bank_name' => 'Banco National', 'account_holder' => 'Account holder', 'account_number' => 'Account number', 'iban' => 'IBAN', 'swift_bic' => 'SWIFT/BIC'],
            'es' => ['bank_name' => 'Banco National', 'account_holder' => 'Titular de la cuenta', 'account_number' => 'Número de cuenta', 'iban' => 'IBAN', 'swift_bic' => 'SWIFT/BIC'],
            'ch' => ['bank_name' => 'Banco National', 'account_holder' => '账户持有人', 'account_number' => '账号', 'iban' => 'IBAN', 'swift_bic' => 'SWIFT/BIC'],
        ],
    ],
];
