<?php
/* =====================================================================
   FILE: includes/request_ticket_catalog.php
   PURPOSE: Canonical 2LOG request catalog for ArgentSphere Request
            Tickets. Delivery is intentionally excluded because it remains
            owned by the completed Delivery Ticket module.
===================================================================== */

declare(strict_types=1);

function request_ticket_field(
    string $key,
    string $label,
    string $type = 'text',
    bool $required = false,
    array $options = [],
    string $placeholder = '',
    array $showWhen = []
): array {
    return [
        'key' => $key,
        'label' => $label,
        'type' => $type,
        'required' => $required,
        'options' => array_values($options),
        'placeholder' => $placeholder,
        'show_when' => $showWhen,
    ];
}

function request_ticket_concern_list(array $labels, array $overrides = []): array {
    $concerns = [];
    foreach ($labels as $label) {
        $label = trim((string)$label);
        if ($label === '') continue;
        $concerns[$label] = array_merge([
            'fields' => [],
            'attachment_required' => false,
        ], $overrides[$label] ?? []);
    }
    return $concerns;
}

/**
 * The key is the exact Department / Service label shown to the requester.
 * responsible_department is the department account that receives the ticket.
 *
 * @return array<string,array<string,mixed>>
 */
function request_ticket_2log_base_catalog(): array {
    static $catalog = null;
    if (is_array($catalog)) return $catalog;

    $csrChannels = [
        'Chat Plugin', 'Facebook Messenger', 'Facebook Comments', 'Instagram Direct',
        'Instagram Comments', 'Chemistry Facebook Messenger', 'Chemistry Facebook Comments',
        'Miomio Facebook Messenger', 'Miomio Facebook Comments', 'Body Facebook Messenger',
        'Body Facebook Comments', 'Body Instagram Direct', 'Body Instagram Comments',
        'TJW Facebook Messenger', 'TJW Facebook Comments',
        'Customized Jewelry Facebook Messenger', 'Customized Jewelry Facebook Comments',
        'TikTok Comments',
    ];
    $csrDestinations = [
        'Digital - Product Details', 'Digital - New Saved Replies Template',
        'Online - Order Status', 'Online - Cancellation', 'Online - Refund',
        'Online - Replacement', 'Online - Uploading of Items',
        'Online - Personalized Name Jewelry / Engraving', 'Retail - Store Pick-Up',
        'Retail - Refund', 'Retail - Replacement', 'Retail - Jewelry Repairs',
        'Retail - Piercing', 'Retail - Customized Jewelry',
        'Retail - Casio / Seiko / G-Shock', 'Production - Critical MTO / Customized',
        'Production - Deep Engrave', 'Production - Jewelry Repairs',
        'Corporate - MTO / Customized Jewelry', 'Corporate - Class / Bull Rings', 'Others',
    ];
    $csrFields = [
        request_ticket_field('brand', 'Brand', 'select', true, ['Ocampos', 'SilverWorks']),
        request_ticket_field('inquiry_channel', 'Inquiry Channel', 'select', true, $csrChannels),
        request_ticket_field('customer_name', 'Customer Name', 'text', true),
        request_ticket_field('order_id', 'Order Number / ID', 'text'),
        request_ticket_field('sales_channel', 'Sales Channel', 'select', false, ['Lazada', 'Shopee', 'Website', 'Offline - Branch']),
        request_ticket_field('concern_destination', 'Concern For Department / Representative', 'select', false, $csrDestinations),
        request_ticket_field('other_concern', 'Other Concern / Destination Details', 'textarea'),
    ];

    $supplierFields = [
        request_ticket_field('payment_mode', 'Mode of Payment / Transfer', 'select', true, ['Manual Check', 'ACA', 'GCash']),
        request_ticket_field('particulars', 'Particulars', 'textarea', true),
        request_ticket_field('amount', 'Amount', 'number', true),
    ];
    $auditItemFields = [
        request_ticket_field('requester_email', 'Email', 'email', true),
        request_ticket_field('requester_name', 'Name', 'text', true),
        request_ticket_field('findings_of', 'Findings Of (Branch / Section)', 'text', true),
        request_ticket_field('transacting_branch', 'Transacting Branch', 'text', true),
        request_ticket_field('adjustment_reason', 'Reason of Adjustment', 'select', true, ['FUP (For Upload) In', 'SR (Sales Return)', 'CC (Changed Code)', 'Negative to Branch']),
        request_ticket_field('adjustment_details', 'Adjustment / Change-Code Details', 'textarea', true),
        request_ticket_field('cc_direction', 'CC IN / CC OUT', 'select', true, ['CC IN', 'CC OUT']),
    ];
    $adlFields = [
        request_ticket_field('branch_source', 'Branch Source', 'text', true),
        request_ticket_field('branch_destination', 'Branch Destination', 'text', true),
    ];
    $purchasingSupplyFields = [
        request_ticket_field('supply_items', 'Supplies / Forms Requested', 'multiselect', true, [
            'Ballpens', 'Carbon Paper', 'Cable Ties', 'Markers', 'Notebooks',
            'Packaging Tape', 'Masking Tape', 'Forms', 'Receipts',
            'Cleaning Materials', 'Other',
        ]),
        request_ticket_field('supply_quantities', 'Item and Quantity Details', 'textarea', true, [], 'List the quantity needed for every selected item.'),
        request_ticket_field('other_supply', 'Other Supply / Form', 'text', true, [], '', ['supply_items' => ['Other']]),
    ];

    $catalog = [
        'ATTENDANCE' => [
            'responsible_department' => 'HR',
            'concerns' => request_ticket_concern_list(['Employee Attendance Logs']),
            'fields' => [
                request_ticket_field('attendance_date', 'Attendance Date', 'date', true),
                request_ticket_field('attendance_concern', 'Attendance Concern', 'select', true, ['Time In', 'Time Out', 'Undertime', 'Overtime', 'Schedule', 'Missing Log', 'Other']),
            ],
        ],
        'CSR CONCERNS' => [
            'responsible_department' => 'CSR',
            'concerns' => request_ticket_concern_list([
                'Earrings', 'Ring', 'Bracelet', 'Necklace', 'Jewelry Set', 'Pendant / Charms',
                'Piercing', 'Repairs', 'E-Cleaning', 'Engraving', 'Customized Jewelry',
                'Personalized Jewelry', 'Order Status', 'Store Location', 'Others',
            ]),
            'fields' => $csrFields,
        ],
        'ACCOUNTING' => [
            'responsible_department' => 'Accounting',
            'attachment_required' => true,
            'concerns' => request_ticket_concern_list([
                'Request for Payment', 'Supplier Payment', 'Netsuite Registration',
                'Sales Book - Renewal & Registration', 'Request Invoice Booklet',
                'Mall Admin Documents', 'City Hall Documents',
            ], [
                'Supplier Payment' => ['fields' => $supplierFields, 'attachment_required' => true],
            ]),
            'fields' => [],
        ],
        'ADMIN' => [
            'responsible_department' => 'Admin',
            'concerns' => request_ticket_concern_list([
                'Sales Invoice', 'Fire Extinguisher', 'Permit', 'Mall Admin Letter',
                'Lalamove Request', 'Flight Booking', 'COR', 'Insurance',
            ], [
                'Sales Invoice' => ['fields' => [request_ticket_field('receipt_quantity', 'Receipt Quantity', 'select', true, ['3', '5', '10', '15'])]],
                'Flight Booking' => ['fields' => [
                    request_ticket_field('passenger_names', 'Passenger Name(s)', 'textarea', true),
                    request_ticket_field('travel_route', 'Origin and Destination', 'text', true),
                    request_ticket_field('departure_date', 'Departure Date', 'date', true),
                    request_ticket_field('return_date', 'Return Date', 'date'),
                ]],
            ]),
            'fields' => [],
        ],
        'AUDIT' => [
            'responsible_department' => 'Audit',
            'concerns' => request_ticket_concern_list([
                'Request', 'Section Adjustment Report', 'Audit Concerns', 'Item Adjustment',
            ], [
                'Request' => ['fields' => [
                    request_ticket_field('audit_request_type', 'Audit Request', 'select', true, [
                        'Added', 'Audit Notebook', 'Color Coding', 'Discrepancy Booklet',
                        'SW Incident Report Forms', 'T.O Incoming & Outgoing Forms',
                        'T.O / Special Audit Inventory', 'Wage Deduction Authority Agreement Forms',
                    ]),
                    request_ticket_field('to_request_date', 'Request T.O Date', 'date', true, [], '', [
                        'audit_request_type' => ['T.O Incoming & Outgoing Forms', 'T.O / Special Audit Inventory'],
                    ]),
                    request_ticket_field('incoming_scoic', 'Incoming SC / OIC', 'text', true, [], '', [
                        'audit_request_type' => ['T.O Incoming & Outgoing Forms', 'T.O / Special Audit Inventory'],
                    ]),
                    request_ticket_field('outgoing_scoic', 'Outgoing SC / OIC', 'text', true, [], '', [
                        'audit_request_type' => ['T.O Incoming & Outgoing Forms', 'T.O / Special Audit Inventory'],
                    ]),
                ]],
                'Section Adjustment Report' => ['fields' => [
                    request_ticket_field('adjustment_report', 'Adjustment Report', 'select', true, ['Change Code', 'Discrepancy']),
                ], 'attachment_required' => true],
                'Audit Concerns' => ['fields' => [request_ticket_field('audit_concern_type', 'Audit Concern Type', 'select', true, ['Audit Inventory Report', 'Audit Classroom'])]],
                'Item Adjustment' => ['fields' => $auditItemFields, 'attachment_required' => true],
            ]),
            'fields' => [],
        ],
        'ADL - OCAMPOS' => [
            'responsible_department' => 'ADL',
            'concerns' => request_ticket_concern_list(['Card / Payment Approval'], [
                'Card / Payment Approval' => ['fields' => [
                    request_ticket_field('assist_by', 'Assist By', 'text', true),
                    request_ticket_field('buddy_by', 'Buddy By', 'text', true),
                    request_ticket_field('amount', 'Amount', 'number', true),
                    request_ticket_field('item_code', 'Item Code', 'text', true),
                ], 'attachment_required' => true],
            ]),
            'fields' => [],
        ],
    ];

    foreach (['MM1', 'MM2', 'MM3', 'SOUTH', 'NORTH', 'VISAYAS', 'MINDANAO'] as $area) {
        $catalog['ADL - ' . $area] = [
            'responsible_department' => 'ADL',
            'concerns' => request_ticket_concern_list(['Area Transfer / Delivery Coordination']),
            'fields' => array_merge([request_ticket_field('area', 'Area', 'text', true, [], $area)], $adlFields),
            'attachment_required' => true,
        ];
    }

    $catalog += [
        'BILLING AND COLLECTION' => [
            'responsible_department' => 'Billing & Collection',
            'concerns' => request_ticket_concern_list([
                'CVR', 'Request Forms', 'Sales Report', 'Incident Report', 'Cash Deposit',
                'Terminal Card Transaction', 'Credit Card Terminal', 'Online Concerns', 'Others',
            ], [
                'CVR' => ['fields' => [
                    request_ticket_field('request_type', 'Request Type', 'select', true, ['CVR', 'CS', 'For Acknowledgement']),
                    request_ticket_field('channel_type', 'Channel Type', 'select', true, ['Shopify', 'Shopee', 'Lazada', 'TikTok']),
                    request_ticket_field('order_id', 'Order ID', 'text', true),
                    request_ticket_field('sku_quantity', 'SKU and Quantity', 'textarea', true),
                    request_ticket_field('cs_number', 'CS Number', 'text'),
                ], 'attachment_required' => true],
            ]),
            'fields' => [],
        ],
        'BRANCH TRANSFER' => [
            'responsible_department' => 'BT (Branch Transfer)',
            'concerns' => request_ticket_concern_list(['BT Form Concerns', 'Inquiry for Items Availability']),
            'fields' => [],
        ],
        'CASH MANAGEMENT' => [
            'responsible_department' => 'Treasury',
            'concerns' => request_ticket_concern_list(['Retail Petty Cash', 'Sales Book Update']),
            'fields' => [],
        ],
        'HR' => [
            'responsible_department' => 'HR',
            'concerns' => request_ticket_concern_list([
                'Alliance Concern - Employee Registration',
                'DOLE Relations & Labor Law Compliance', 'Employer / Employee Relations',
                'Evaluation Performance', 'Employee Branch Re-Shuffle',
                'Government Mandatory Benefits', 'HR Forms', 'Memos',
                'Newly Hired Employee Requirements + Biometric / Employee Code',
                'Payroll - PMBSI Employees', 'Recruitment', 'Staff Training', 'Uniform Request',
            ], [
                'Employer / Employee Relations' => ['attachment_required' => true],
            ]),
            'fields' => [],
        ],
        'MARKETING' => [
            'responsible_department' => 'Marketing & Creatives',
            'concerns' => request_ticket_concern_list([
                'Retail - Mall Event', 'Retail - Activation of New Affiliate Account',
                'Retail - Request Mall Ads', 'Digital - Mall Social Media Posting',
                'Retail - POP Collateral', 'Digital - Online Posting',
                'Partnerships / Events - Event Request', 'Brand - Event Collateral',
                'Digital - Social Media Captions', 'Retail - Affiliate Asset & Caption',
                'Retail - Balloons', 'Brand - Campaign POP Standees',
                'Activation of Affiliate Account',
            ]),
            'fields' => [],
        ],
        'VM AND CREATIVE' => [
            'responsible_department' => 'Marketing & Creatives',
            'concerns' => request_ticket_concern_list([
                'Collateral / Branch Needs', 'Design and Layout', 'Certificates',
            ], [
                'Design and Layout' => ['fields' => [
                    request_ticket_field('project_type', 'Project Type', 'select', true, ['Digital Post', 'Mall Ads']),
                    request_ticket_field('content_type', 'Content Type', 'select', true, ['Static / Photo', 'Video', 'For Print']),
                    request_ticket_field('preferred_content', 'Preferred Content', 'textarea', true),
                    request_ticket_field('product_or_service', 'Product / Service to Highlight', 'textarea', true),
                    request_ticket_field('mall_guidelines', 'Mall Guidelines', 'textarea', true, [], '', ['project_type' => ['Mall Ads']]),
                    request_ticket_field('mall_logo', 'Mall Logo / Logo Reference', 'text', false, [], 'Enter a file or reference description if applicable.', ['project_type' => ['Mall Ads']]),
                    request_ticket_field('social_media_post', 'Social Media Post Details', 'textarea', true, [], '', ['project_type' => ['Digital Post']]),
                    request_ticket_field('caption', 'Caption', 'textarea', true, [], '', ['project_type' => ['Digital Post']]),
                    request_ticket_field('art_copy', 'Art Copy', 'textarea', true),
                    request_ticket_field('target_posting_date', 'Target Posting Date', 'date', true),
                    request_ticket_field('sku', 'SKU', 'text'),
                    request_ticket_field('reference_link', 'Reference Link', 'text'),
                ], 'attachment_required' => true],
                'Collateral / Branch Needs' => ['attachment_required' => true],
                'Certificates' => ['fields' => [
                    request_ticket_field('certificate_information', 'Additional Certificate Information', 'textarea', true),
                ]],
            ]),
            'fields' => [],
        ],
        'MIS' => [
            'responsible_department' => 'MIS',
            'concerns' => request_ticket_concern_list([
                'CCTV', 'Biometric Concerns', 'Inventory Sheets', 'Computer - Hardware',
                'Computer - Software', 'Alliance Concern', 'Internet', 'Laptop Borrow',
                'New Email Address', 'TeamViewer Assistance', 'Ticketing Concern',
                'Burglar Alarm', 'For MIS Only - CCTV', 'For MIS Only - Biometric',
                'For MIS Only - Hardware / Software', 'Others',
            ]),
            'fields' => [request_ticket_field('oasis_concern', 'OASIS Concern', 'select', true, [
                'Not Applicable', 'Activate / Deactivate', 'Transfer Account',
                'Inventory Adjustment', 'Backdate', 'SRR Approval',
            ])],
        ],
        'OCAMPOS - STOCK CONTROL' => [
            'responsible_department' => 'Stock Control / Stock Management',
            'concerns' => request_ticket_concern_list([
                'Jobs Department', 'Discount Approval', 'Concerns',
            ], [
                'Jobs Department' => ['fields' => [
                    request_ticket_field('job_source', 'Source', 'select', true, ['Customer Items', 'Ocampos Items', 'SilverWorks Branch']),
                    request_ticket_field('customer_name', 'Customer Name', 'text', true),
                    request_ticket_field('contact_number', 'Contact Number', 'text', true),
                    request_ticket_field('jobs_number', 'Jobs / RR / LWF Number', 'text', true),
                    request_ticket_field('item_category', 'Item Category', 'text', true),
                    request_ticket_field('quantity', 'Quantity', 'number', true),
                    request_ticket_field('item_description', 'Item Description', 'textarea', true),
                    request_ticket_field('job_description', 'Job Description', 'textarea', true),
                    request_ticket_field('service_code', 'Code of Services', 'text', true),
                    request_ticket_field('resize_required', 'Resize?', 'select', true, ['No', 'Yes']),
                    request_ticket_field('size_from', 'Size From', 'text', true, [], '', ['resize_required' => ['Yes']]),
                    request_ticket_field('size_to', 'Size To', 'text', true, [], '', ['resize_required' => ['Yes']]),
                    request_ticket_field('goldsmith', 'Goldsmith', 'text', true),
                    request_ticket_field('gold_used', 'Gold Used', 'textarea', true, [], 'Include CGS, karat, and quantity when applicable.'),
                    request_ticket_field('due_date', 'Due Date', 'date', true),
                    request_ticket_field('amount', 'Amount', 'number', true),
                    request_ticket_field('payment_status', 'Payment Status', 'select', true, ['Quotation', 'Down Payment', 'Full Payment', 'No Charge']),
                    request_ticket_field('initial_payment', 'Initial Payment', 'number', false, [], '', ['payment_status' => ['Down Payment']]),
                    request_ticket_field('balance', 'Balance', 'number', false, [], '', ['payment_status' => ['Down Payment']]),
                    request_ticket_field('invoice_number', 'Invoice Number', 'text', true),
                    request_ticket_field('alliance_number', 'Alliance Number', 'text', true),
                ], 'attachment_required' => true],
                'Discount Approval' => ['fields' => [
                    request_ticket_field('item_code', 'Item Code', 'text', true),
                    request_ticket_field('amount', 'Amount', 'number', true),
                    request_ticket_field('percentage', 'Percentage Given', 'number', true),
                    request_ticket_field('receipt_number', 'Receipt Number', 'text', true),
                    request_ticket_field('payment_mode', 'Mode of Payment', 'text', true),
                    request_ticket_field('remarks', 'Remarks', 'textarea', true),
                ]],
            ]),
            'fields' => [],
        ],
        'ONLINE' => [
            'responsible_department' => 'Online',
            'concerns' => request_ticket_concern_list([
                'Online Orders - Status', 'Online Inquiries',
                'Retail - Activation of Affiliate Account', 'Retail - Online Selling Inquiry',
                'Affiliates / Organic', 'Online Orders - Replacement',
                'Retail - Online Selling Orders',
            ]),
            'fields' => [],
        ],
        'PAYROLL' => [
            'responsible_department' => 'Payroll',
            'concerns' => request_ticket_concern_list([
                '13th Month', 'Government Loans / Reimbursements / Certificates',
                'Government Remittances', 'Income Tax Return - 2316', 'Last Pay',
                'Payroll Adjustment', 'Payroll Attachment Forms', 'Payroll Deduction',
            ]),
            'fields' => [request_ticket_field('employee_name', 'Employee Name', 'text')],
        ],
        'PMMD' => [
            'responsible_department' => 'PMMD',
            'concerns' => request_ticket_concern_list([
                'Repairs', 'Lighting Fixtures', 'Showcase', 'Repaint / Painting Works',
                'Media Player', 'Delivery', 'Ingress / Setup', 'Signages', 'Renovation',
                'Packaging', 'Egress / Pull-out', 'Emergency Light',
            ]),
            'fields' => [],
        ],
        'PRODUCTION' => [
            'responsible_department' => 'Production',
            'concerns' => request_ticket_concern_list(['Production Request']),
            'fields' => [],
        ],
        'PURCHASING' => [
            'responsible_department' => 'Purchasing',
            'concerns' => request_ticket_concern_list([
                'Retail Supplies', 'Accountable Items', 'Head Office Supplies',
                'Accountability - Print-out Request', 'Production Materials',
                'Pull-out - Accountable Items', 'PMMD Materials',
            ], [
                'Retail Supplies' => ['fields' => $purchasingSupplyFields],
                'Accountable Items' => ['fields' => $purchasingSupplyFields],
                'Head Office Supplies' => ['fields' => $purchasingSupplyFields],
                'Accountability - Print-out Request' => ['fields' => [
                    request_ticket_field('printout_details', 'Accountability Print-out Details', 'textarea', true),
                ]],
                'Production Materials' => ['fields' => [
                    request_ticket_field('materials_and_quantities', 'Production Materials and Quantities', 'textarea', true),
                ]],
                'Pull-out - Accountable Items' => ['fields' => [
                    request_ticket_field('pullout_items', 'Accountable Items for Pull-out', 'textarea', true),
                ]],
                'PMMD Materials' => ['fields' => [
                    request_ticket_field('materials_and_quantities', 'PMMD Materials and Quantities', 'textarea', true),
                ]],
            ]),
            'fields' => [],
        ],
        'STOCK MANAGEMENT' => [
            'responsible_department' => 'Stock Control / Stock Management',
            'concerns' => request_ticket_concern_list([
                'Stock Request Items', 'Barcode Request', 'Items Inquiry',
                'Items Concern / TS Concern', 'Casio Concerns', 'Defective Items',
                'Items Follow Ups',
                'Affiliates - For Upload', 'Affiliates - Item Inquiry',
                'MYOB (0 Qty) - Request for TS',
            ]),
            'fields' => [],
        ],
        'CORPORATE' => [
            'responsible_department' => 'Corporate',
            'concerns' => request_ticket_concern_list(['Corporate Concerns']),
            'fields' => [],
        ],
        'OCAMPOS - BILLING & COLLECTION' => [
            'responsible_department' => 'Billing & Collection',
            'concerns' => request_ticket_concern_list(['Sales Report', 'Request Forms'], [
                'Request Forms' => ['fields' => [
                    request_ticket_field('requested_form', 'Request Form', 'select', true, [
                        'Sales Report', 'Layby Agreement', 'Transmittal',
                        'Stock Transfer Slip', 'Thermal Paper', 'Terminal Paper',
                    ]),
                ]],
            ]),
            'fields' => [],
        ],
        'OCAMPOS - CREATIVE/CERTIFICATE' => [
            'responsible_department' => 'Marketing & Creatives',
            'concerns' => request_ticket_concern_list(['Creative / Certificate Request']),
            'fields' => [
                request_ticket_field('si_number', 'SI Number', 'text', true),
                request_ticket_field('customer_name', 'Customer Name', 'text', true),
                request_ticket_field('item_code', 'Item Code', 'text', true),
                request_ticket_field('item_description', 'Item Description', 'textarea', true),
                request_ticket_field('purchase_date', 'Date of Purchase', 'date', true),
                request_ticket_field('date_needed', 'Date Needed', 'date', true),
            ],
        ],
        'BTF TICKET CREATION' => [
            'responsible_department' => 'BT (Branch Transfer)',
            'concerns' => request_ticket_concern_list(['BTF Ticket Creation']),
            'fields' => [],
        ],
        'CSR SALES' => [
            'responsible_department' => 'CSR',
            'concerns' => request_ticket_concern_list(['CSR Sales Request']),
            'fields' => $csrFields,
        ],
        'OCAMPOS - MARKETING' => [
            'responsible_department' => 'Marketing & Creatives',
            'concerns' => request_ticket_concern_list(['Ocampos Marketing Concern']),
            'fields' => [request_ticket_field('campaign_date', 'Campaign / Event Date', 'date')],
        ],
    ];

    return $catalog;
}

function request_ticket_2log_service_option_type(): string {
    return 'rqs_2log_services';
}

function request_ticket_2log_concern_option_type(string $service): string {
    return 'rqc_' . substr(sha1('concern|' . $service), 0, 16);
}

function request_ticket_2log_field_option_type(string $service, string $fieldKey): string {
    return 'rqf_' . substr(sha1('field|' . $service . '|' . $fieldKey), 0, 16);
}

function request_ticket_2log_option_values(string $type, array $fallback): array {
    global $conn;
    if (isset($conn) && $conn instanceof mysqli && function_exists('ticket_option_values')) {
        return ticket_option_values($conn, $type, true);
    }
    return array_values($fallback);
}

function request_ticket_2log_collect_fields(array $serviceConfig): array {
    $fields = [];
    foreach (($serviceConfig['fields'] ?? []) as $field) {
        $key = trim((string)($field['key'] ?? ''));
        if ($key !== '') $fields[$key] = $field;
    }
    foreach (($serviceConfig['concerns'] ?? []) as $concernConfig) {
        foreach (($concernConfig['fields'] ?? []) as $field) {
            $key = trim((string)($field['key'] ?? ''));
            if ($key !== '' && !isset($fields[$key])) $fields[$key] = $field;
        }
    }
    return $fields;
}

function request_ticket_2log_dependency_keys(array $serviceConfig): array {
    $dependencies = [];
    foreach (request_ticket_2log_collect_fields($serviceConfig) as $field) {
        foreach (array_keys(is_array($field['show_when'] ?? null) ? $field['show_when'] : []) as $key) {
            $dependencies[(string)$key] = true;
        }
    }
    return $dependencies;
}

/**
 * Extends System Configuration -> Ticket Options with every 2LOG list:
 * Department / Service, each service's Concern dropdown, and every nested
 * select or multiple-selection field. Hash-based type keys stay stable while
 * human-readable labels remain free to evolve in the UI.
 */
function request_ticket_2log_option_definitions(): array {
    static $definitions = null;
    if (is_array($definitions)) return $definitions;

    $baseCatalog = request_ticket_2log_base_catalog();
    $definitions = [
        request_ticket_2log_service_option_type() => [
            'label' => '2LOG Department / Service',
            'singular' => '2LOG Department / Service',
            'defaults' => array_keys($baseCatalog),
            'section' => '2log_services',
            'input_type' => 'select',
            'allow_add' => false,
            'lock_default_labels' => true,
            'require_one_active' => true,
            'description' => 'Controls which approved 2LOG service sections appear on new Request Tickets.',
        ],
    ];

    foreach ($baseCatalog as $serviceName => $serviceConfig) {
        $concernType = request_ticket_2log_concern_option_type($serviceName);
        $definitions[$concernType] = [
            'label' => '2LOG · ' . $serviceName . ' · Concerns',
            'singular' => $serviceName . ' Concern',
            'defaults' => array_keys($serviceConfig['concerns'] ?? []),
            'section' => '2log_concerns',
            'input_type' => 'select',
            'request_service' => $serviceName,
            'allow_add' => true,
            'lock_default_labels' => true,
            'require_one_active' => true,
            'description' => 'Concern / Request Type choices shown after selecting ' . $serviceName . '.',
        ];

        $dependencyKeys = request_ticket_2log_dependency_keys($serviceConfig);
        foreach (request_ticket_2log_collect_fields($serviceConfig) as $fieldKey => $field) {
            $fieldType = (string)($field['type'] ?? 'text');
            $defaults = array_values(is_array($field['options'] ?? null) ? $field['options'] : []);
            if (!in_array($fieldType, ['select', 'multiselect'], true) || !$defaults) continue;
            $optionType = request_ticket_2log_field_option_type($serviceName, (string)$fieldKey);
            $isDependency = isset($dependencyKeys[(string)$fieldKey]);
            $definitions[$optionType] = [
                'label' => '2LOG · ' . $serviceName . ' · ' . (string)($field['label'] ?? $fieldKey),
                'singular' => (string)($field['label'] ?? $fieldKey) . ' Choice',
                'defaults' => $defaults,
                'section' => '2log_fields',
                'input_type' => $fieldType,
                'request_service' => $serviceName,
                'field_key' => (string)$fieldKey,
                'allow_add' => !$isDependency,
                'lock_default_labels' => true,
                'require_one_active' => true,
                'description' => $fieldType === 'multiselect'
                    ? 'Choices available in the multiple-selection field.'
                    : ($isDependency ? 'System-linked choices that control conditional follow-up fields.' : 'Choices available in this dropdown field.'),
            ];
        }
    }

    return $definitions;
}

function request_ticket_2log_apply_field_options(string $serviceName, array &$serviceConfig): void {
    $replaceOptions = static function (array &$fields) use ($serviceName): void {
        foreach ($fields as &$field) {
            $fieldType = (string)($field['type'] ?? 'text');
            $defaults = array_values(is_array($field['options'] ?? null) ? $field['options'] : []);
            if (!in_array($fieldType, ['select', 'multiselect'], true) || !$defaults) continue;
            $field['options'] = request_ticket_2log_option_values(
                request_ticket_2log_field_option_type($serviceName, (string)($field['key'] ?? '')),
                $defaults
            );
        }
        unset($field);
    };

    $serviceFields = $serviceConfig['fields'] ?? [];
    $replaceOptions($serviceFields);
    $serviceConfig['fields'] = $serviceFields;
    foreach (($serviceConfig['concerns'] ?? []) as $concernName => $concernConfig) {
        $concernFields = $concernConfig['fields'] ?? [];
        $replaceOptions($concernFields);
        $serviceConfig['concerns'][$concernName]['fields'] = $concernFields;
    }
}

function request_ticket_2log_catalog(): array {
    static $catalog = null;
    if (is_array($catalog)) return $catalog;

    $baseCatalog = request_ticket_2log_base_catalog();
    $activeServices = request_ticket_2log_option_values(
        request_ticket_2log_service_option_type(),
        array_keys($baseCatalog)
    );
    $catalog = [];
    foreach ($activeServices as $serviceName) {
        if (!isset($baseCatalog[$serviceName])) continue;
        $serviceConfig = $baseCatalog[$serviceName];
        $defaultConcerns = $serviceConfig['concerns'] ?? [];
        $activeConcerns = request_ticket_2log_option_values(
            request_ticket_2log_concern_option_type($serviceName),
            array_keys($defaultConcerns)
        );
        $configuredConcerns = [];
        foreach ($activeConcerns as $concernName) {
            $configuredConcerns[$concernName] = $defaultConcerns[$concernName] ?? [
                'fields' => [],
                'attachment_required' => false,
            ];
        }
        $serviceConfig['concerns'] = $configuredConcerns;
        request_ticket_2log_apply_field_options($serviceName, $serviceConfig);
        $catalog[$serviceName] = $serviceConfig;
    }

    return $catalog;
}

function request_ticket_2log_services(): array {
    return array_keys(request_ticket_2log_catalog());
}

function request_ticket_2log_responsible_departments(): array {
    $departments = [];
    foreach (request_ticket_2log_catalog() as $service) {
        $department = trim((string)($service['responsible_department'] ?? ''));
        if ($department !== '') $departments[strtolower($department)] = $department;
        foreach (($service['concerns'] ?? []) as $concern) {
            $override = trim((string)($concern['responsible_department'] ?? ''));
            if ($override !== '') $departments[strtolower($override)] = $override;
        }
    }
    natcasesort($departments);
    return array_values($departments);
}

function request_ticket_2log_find(string $service, string $concern): ?array {
    $catalog = request_ticket_2log_catalog();
    if (!isset($catalog[$service])) return null;
    $serviceConfig = $catalog[$service];
    if (!isset($serviceConfig['concerns'][$concern])) return null;
    $concernConfig = $serviceConfig['concerns'][$concern];
    return [
        'service' => $service,
        'concern' => $concern,
        'responsible_department' => (string)($concernConfig['responsible_department'] ?? $serviceConfig['responsible_department']),
        'fields' => request_ticket_2log_effective_fields($serviceConfig, $concernConfig),
        'attachment_required' => (bool)(($concernConfig['attachment_required'] ?? false) || ($serviceConfig['attachment_required'] ?? false)),
    ];
}

function request_ticket_2log_effective_fields(array $serviceConfig, array $concernConfig): array {
    $fields = [];
    foreach (array_merge($serviceConfig['fields'] ?? [], $concernConfig['fields'] ?? []) as $field) {
        $key = (string)($field['key'] ?? '');
        if ($key !== '') $fields[$key] = $field;
    }
    return array_values($fields);
}

function request_ticket_2log_field_is_active(array $field, array $submitted): bool {
    $rules = $field['show_when'] ?? [];
    if (!is_array($rules) || !$rules) return true;
    foreach ($rules as $dependencyKey => $allowedValues) {
        $allowed = is_array($allowedValues) ? array_map('strval', $allowedValues) : [(string)$allowedValues];
        $submittedValue = $submitted[(string)$dependencyKey] ?? '';
        if (is_array($submittedValue)) {
            $submittedValues = array_map(static fn($value): string => trim((string)$value), $submittedValue);
            if (!array_intersect($submittedValues, $allowed)) return false;
        } elseif (!in_array(trim((string)$submittedValue), $allowed, true)) {
            return false;
        }
    }
    return true;
}

/**
 * @return array{ok:bool,details:array<int,array{key:string,label:string,value:string}>,error:string}
 */
function request_ticket_2log_validate_details(array $route, array $submitted): array {
    $details = [];
    foreach ($route['fields'] as $field) {
        $key = (string)$field['key'];
        $label = (string)$field['label'];
        if (!request_ticket_2log_field_is_active($field, $submitted)) continue;
        $rawValue = $submitted[$key] ?? '';
        $isMultiselect = ($field['type'] ?? '') === 'multiselect';
        if (is_object($rawValue) || (is_array($rawValue) && !$isMultiselect)) {
            return ['ok' => false, 'details' => [], 'error' => 'Invalid value submitted for ' . strtolower($label) . '.'];
        }
        if ($isMultiselect) {
            $rawValues = is_array($rawValue) ? $rawValue : ($rawValue === '' ? [] : [$rawValue]);
            $values = [];
            foreach ($rawValues as $rawItem) {
                if (is_array($rawItem) || is_object($rawItem)) {
                    return ['ok' => false, 'details' => [], 'error' => 'Invalid value submitted for ' . strtolower($label) . '.'];
                }
                $item = trim((string)$rawItem);
                if ($item !== '') $values[$item] = $item;
            }
            $values = array_values($values);
            if (!empty($field['required']) && !$values) {
                return ['ok' => false, 'details' => [], 'error' => $label . ' is required.'];
            }
            $options = array_map('strval', $field['options'] ?? []);
            foreach ($values as $item) {
                if ($options && !in_array($item, $options, true)) {
                    return ['ok' => false, 'details' => [], 'error' => 'Select a valid ' . strtolower($label) . '.'];
                }
            }
            if ($values) {
                $details[] = ['key' => $key, 'label' => $label, 'value' => implode(', ', $values)];
            }
            continue;
        }
        $value = trim((string)$rawValue);
        if (!empty($field['required']) && $value === '') {
            return ['ok' => false, 'details' => [], 'error' => $label . ' is required.'];
        }
        if ($value === '') continue;
        if (mb_strlen($value) > 5000) {
            return ['ok' => false, 'details' => [], 'error' => $label . ' is too long.'];
        }
        $options = $field['options'] ?? [];
        if ($options && !in_array($value, $options, true)) {
            return ['ok' => false, 'details' => [], 'error' => 'Select a valid ' . strtolower($label) . '.'];
        }
        if (($field['type'] ?? '') === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'details' => [], 'error' => 'Enter a valid ' . strtolower($label) . '.'];
        }
        if (($field['type'] ?? '') === 'number' && !is_numeric($value)) {
            return ['ok' => false, 'details' => [], 'error' => $label . ' must be a number.'];
        }
        if (($field['type'] ?? '') === 'date') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                return ['ok' => false, 'details' => [], 'error' => 'Enter a valid ' . strtolower($label) . '.'];
            }
        }
        $details[] = ['key' => $key, 'label' => $label, 'value' => $value];
    }
    return ['ok' => true, 'details' => $details, 'error' => ''];
}

function request_ticket_2log_encode(string $service, string $concern, array $route, array $details): string {
    return json_encode([
        'version' => 2,
        'service' => $service,
        'concern' => $concern,
        'responsible_department' => (string)$route['responsible_department'],
        'details' => $details,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function request_ticket_2log_decode(?string $json): array {
    $json = trim((string)$json);
    if ($json === '') return [];
    try {
        $decoded = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
        return is_array($decoded) ? $decoded : [];
    } catch (Throwable $error) {
        return [];
    }
}

function request_ticket_2log_summary(string $service, string $concern, array $details): string {
    $lines = ['2LOG Department / Service: ' . $service, '2LOG Concern: ' . $concern];
    foreach ($details as $detail) {
        $lines[] = (string)$detail['label'] . ': ' . (string)$detail['value'];
    }
    return implode("\n", $lines);
}

function request_ticket_2log_client_catalog(): array {
    $client = [];
    foreach (request_ticket_2log_catalog() as $serviceName => $serviceConfig) {
        $concerns = [];
        foreach ($serviceConfig['concerns'] as $concernName => $concernConfig) {
            $route = request_ticket_2log_find($serviceName, $concernName);
            $concerns[$concernName] = [
                'responsibleDepartment' => $route['responsible_department'],
                'fields' => $route['fields'],
                'attachmentRequired' => $route['attachment_required'],
            ];
        }
        $client[$serviceName] = ['concerns' => $concerns];
    }
    return $client;
}
