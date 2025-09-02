# Order Management Module - Trims Booking Sub-module

## Overview
The Trims Booking module (`trims_booking.php`) manages the procurement of trims and accessories required for garment production. It handles supplier selection, quantity calculations, delivery schedules, and booking terms for various trims items like buttons, zippers, labels, threads, and other accessories.

## Form Structure

### Master Form: `trimsbooking_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from trims_booking.php line 317
form_validation('cbo_company_name*cbo_buyer_name*txt_booking_date*txt_delivery_date','Company Name*Buyer Name*Supplier Name*Booking Date*Delivery Date')
```

#### Complete Master Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Booking Number** | `txt_booking_no` | text_boxes | **Yes** | - | readonly | Auto-generated or browse popup |
| **Job Number** | `txt_job_no` | text_boxes | No | - | readonly, hidden | Job number reference |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads supplier/buyer | Company selection |
| **Buyer Name** | `cbo_buyer_name` | dropdown | **Yes** | - | - | Buyer selection |
| **Supplier Name** | `cbo_supplier_name` | dropdown | No | - | - | Supplier selection |
| **Booking Date** | `txt_booking_date` | datepicker | **Yes** | - | disabled | Booking creation date |
| **Delivery Date** | `txt_delivery_date` | datepicker | **Yes** | - | onChange="set_delv_date()" | Expected delivery date |
| **Currency** | `cbo_currency` | dropdown | No | - | onChange="currency_populate()" | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | No | - | - | Exchange rate |
| **Pay Mode** | `cbo_pay_mode` | dropdown | No | - | - | Payment mode |
| **Source** | `cbo_source` | dropdown | No | - | - | Source selection |
| **Is Short** | `cbo_isshort` | dropdown | No | - | - | Short booking flag |
| **Attention** | `txt_attention` | text_boxes | No | - | - | Attention/contact person |
| **Remarks** | `txt_remarks` | text_boxes | No | - | - | General remarks |

### Trims Details Form: `trimsbooking_2`

#### Trims Booking Details Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **PO Number** | `txt_po_no` | text_boxes | **Yes** | Purchase order selection |
| **PO ID** | `txt_po_id` | text_boxes | **Yes** | Hidden PO ID reference |
| **Trim Group ID** | `txt_trim_group_id` | text_boxes | **Yes** | Hidden trim group reference |
| **Country Name** | `txt_country_name` | text_boxes | No | Country selection (popup) |
| **Country ID** | `txt_country` | text_boxes | No | Hidden country ID |
| **Garment Item** | `cbo_gmt_item_id` | dropdown | **Yes** | Garment item selection |
| **Trims Group** | `cbo_trim_precost_id` | dropdown | **Yes** | Trims group selection |
| **Sensitivity** | `cbo_colorsizesensitive` | dropdown | **Yes** | Color/size sensitivity |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Delivery Date** | `txt_delevary_date` | datepicker | **Yes** | Item delivery date |
| **Required Quantity** | `txt_req_quantity` | text_boxes_numeric | No | Required quantity (readonly) |
| **Quantity** | `txt_quantity` | text_boxes_numeric | **Yes** | Booking quantity |
| **Exchange Rate** | `txt_exchange_rate_dtls` | text_boxes_numeric | No | Exchange rate (readonly) |
| **Average Price** | `txt_avg_price` | text_boxes_numeric | **Yes** | Unit price |
| **Amount** | `txt_amount` | text_boxes_numeric | No | Total amount (readonly) |
| **Pre-cost Description** | `txt_pre_des` | text_boxes | No | Hidden pre-cost description |
| **Pre-cost Brand Supplier** | `txt_pre_brand_sup` | text_boxes | No | Hidden brand supplier |
| **Update Details ID** | `txt_update_dtls_id` | text_boxes | No | Hidden update reference |

## Database Schema

### Primary Table: `wo_booking_mst` (Shared with Fabric Booking)

```sql
CREATE TABLE wo_booking_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_type INT NOT NULL DEFAULT 1,
    is_short INT NOT NULL DEFAULT 2,
    booking_no_prefix VARCHAR(100),
    booking_no_prefix_num INT,
    booking_no VARCHAR(100) NOT NULL UNIQUE,
    company_id INT NOT NULL,
    buyer_id INT NOT NULL,
    job_no VARCHAR(100) NOT NULL,
    po_break_down_id TEXT,
    item_category INT NOT NULL DEFAULT 4, -- 4 for Trims
    supplier_id INT,
    currency_id INT,
    exchange_rate DECIMAL(12,4),
    pay_mode INT,
    source INT,
    booking_date DATE NOT NULL,
    delivery_date DATE NOT NULL,
    attention VARCHAR(500),
    remarks VARCHAR(500),
    entry_form INT DEFAULT 43, -- 43 for Trims Booking
    is_approved INT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (buyer_id) REFERENCES lib_buyer(id),
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    FOREIGN KEY (supplier_id) REFERENCES lib_supplier(id),
    INDEX idx_booking_no (booking_no),
    INDEX idx_job_no (job_no),
    INDEX idx_booking_date (booking_date),
    INDEX idx_item_category (item_category)
);
```

### Secondary Table: `wo_booking_dtls` (Trims Specific)

```sql
CREATE TABLE wo_booking_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no VARCHAR(100) NOT NULL,
    po_break_down_id INT NOT NULL,
    pre_cost_fabric_cost_dtls_id INT NOT NULL, -- References wo_pre_cost_trim_cost_dtls
    booking_no VARCHAR(100) NOT NULL,
    booking_type INT NOT NULL DEFAULT 1,
    is_short INT NOT NULL DEFAULT 2,
    trim_group INT NOT NULL,
    description VARCHAR(500),
    brand_supplier VARCHAR(200),
    uom INT NOT NULL,
    sensitivity INT,
    wo_qnty DECIMAL(12,4) NOT NULL,
    exchange_rate DECIMAL(12,4),
    rate DECIMAL(12,4) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    delivery_date DATE,
    cons_break_down TEXT,
    country_id_string TEXT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (booking_no) REFERENCES wo_booking_mst(booking_no),
    FOREIGN KEY (pre_cost_fabric_cost_dtls_id) REFERENCES wo_pre_cost_trim_cost_dtls(id),
    FOREIGN KEY (trim_group) REFERENCES lib_item_group(id),
    INDEX idx_booking_no (booking_no),
    INDEX idx_job_no (job_no),
    INDEX idx_po_breakdown (po_break_down_id),
    INDEX idx_trim_group (trim_group)
);
```

### Related Table: `wo_trim_book_con_dtls` (Trims Consumption Details)

```sql
CREATE TABLE wo_trim_book_con_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    wo_trim_booking_dtls_id INT NOT NULL,
    booking_no VARCHAR(100) NOT NULL,
    job_no VARCHAR(100) NOT NULL,
    po_break_down_id INT NOT NULL,
    color_number_id INT,
    gmts_sizes INT,
    item_color VARCHAR(100),
    item_size VARCHAR(100),
    cons DECIMAL(12,4),
    process_loss_percent DECIMAL(5,2),
    requirment DECIMAL(12,4),
    pcs DECIMAL(12,2),
    color_size_table_id INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (wo_trim_booking_dtls_id) REFERENCES wo_booking_dtls(id),
    FOREIGN KEY (booking_no) REFERENCES wo_booking_mst(booking_no),
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    INDEX idx_booking_dtls (wo_trim_booking_dtls_id),
    INDEX idx_booking_no (booking_no),
    INDEX idx_color_size (color_number_id, gmts_sizes)
);
```

## Business Logic Examples

### 1. Master Form Validation
```javascript
function fnc_trims_booking(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    if(document.getElementById('id_approved_id').value==1) {
        alert("This booking is approved");
        return;
    }
    
    var data_all = "";
    if (form_validation('cbo_company_name*cbo_buyer_name*txt_booking_date*txt_delivery_date','Company Name*Buyer Name*Supplier Name*Booking Date*Delivery Date')==false) {
        return;
    }
    
    data_all = data_all + get_submitted_data_string('txt_booking_no*txt_job_no*cbo_company_name*cbo_buyer_name*cbo_supplier_name*cbo_currency*txt_exchange_rate*txt_booking_date*txt_delivery_date*cbo_pay_mode*cbo_source*txt_attention*cbo_isshort*txt_remarks',"../../");
    
    var data = "action=save_update_delete&operation="+operation+data_all;
}
```

### 2. Trims Details Form Validation
```javascript
function fnc_trims_booking_dtls(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    if(document.getElementById('id_approved_id').value==1) {
        alert("This booking is approved");
        return;
    }
    
    // Budget validation
    var exeed_budge_qty = document.getElementById('exeed_budge_qty').value;
    var exeed_budge_amount = document.getElementById('exeed_budge_amount').value;
    var amount_exceed_level = document.getElementById('amount_exceed_level').value;
    
    if(exeed_budge_qty==1) {
        alert("Budget Quantity Exceeded");
        return;
    }
    
    if(exeed_budge_amount==1 && amount_exceed_level==1) {
        alert("Budget Amount Exceeded");
        return;
    }
    
    if (form_validation('txt_po_no*cbo_trim_precost_id*txt_quantity*txt_avg_price','PO No*Trims Group*Quantity*Avg Price')==false) {
        return;
    }
    
    var data = "action=save_update_delete_dtls&operation="+operation+get_submitted_data_string('txt_booking_no*txt_job_no*txt_po_id*txt_trim_group_id*cbo_trim_precost_id*txt_country*cbo_gmt_item_id*cbo_colorsizesensitive*txt_req_quantity*txt_quantity*txt_avg_price*txt_amount*txt_delevary_date*txt_exchange_rate_dtls*txt_pre_des*txt_pre_brand_sup*txt_update_dtls_id',"../../");
}
```

### 3. Currency Population
```javascript
function currency_populate(currency_id) {
    if(currency_id == 1) {
        document.getElementById('txt_exchange_rate').value = 1;
        document.getElementById('txt_exchange_rate').disabled = true;
    } else {
        document.getElementById('txt_exchange_rate').disabled = false;
        var booking_date = document.getElementById('txt_booking_date').value;
        var response = return_global_ajax_value(currency_id+"**"+booking_date, 'check_conversion_rate', '', 'requires/trims_booking_controller');
        var response = response.split("_");
        document.getElementById('txt_exchange_rate').value = response[1];
    }
}
```

### 4. Pre-cost Data Population
```javascript
function set_precost_data(trim_group_id, type) {
    if(type == 1) {
        var po_id = document.getElementById('txt_po_id').value;
        var job_no = document.getElementById('txt_job_no').value;
        
        if(po_id != "" && trim_group_id != 0) {
            var precost_data = return_global_ajax_value(po_id+"**"+trim_group_id+"**"+job_no, 'populate_precost_data', '', 'requires/trims_booking_controller');
            var precost_data_arr = precost_data.split("_");
            
            document.getElementById('txt_pre_des').value = precost_data_arr[0];
            document.getElementById('txt_pre_brand_sup').value = precost_data_arr[1];
            document.getElementById('cbo_uom').value = precost_data_arr[2];
            document.getElementById('txt_req_quantity').value = precost_data_arr[3];
            document.getElementById('txt_avg_price').value = precost_data_arr[4];
        }
    }
}
```

### 5. Booking Generation
```javascript
function fnc_generate_booking() {
    var po_id = document.getElementById('txt_po_id').value;
    var trim_group_id = document.getElementById('cbo_trim_precost_id').value;
    var sensitivity = document.getElementById('cbo_colorsizesensitive').value;
    
    if(po_id != "" && trim_group_id != 0) {
        var data = "action=generate_trim_booking_popup"+get_submitted_data_string('txt_po_id*cbo_trim_precost_id*cbo_colorsizesensitive*txt_job_no',"../../");
        
        http.open("POST","requires/trims_booking_controller.php",true);
        http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
        http.send(data);
        http.onreadystatechange = fnc_generate_booking_reponse;
    }
}

function fnc_generate_booking_reponse() {
    if(http.readyState == 4) {
        document.getElementById('listview_dtls').innerHTML = http.responseText;
    }
}
```

### 6. Copy Value Function
```javascript
function copy_value(value, field_id, i) {
    var copy_val = document.getElementById('copy_val').checked;
    var rowCount = $('#tbl_trim_booking tr').length;
    
    if(copy_val == true) {
        for(var j=i; j<=rowCount; j++) {
            if(document.getElementById(field_id+j)) {
                document.getElementById(field_id+j).value = value;
                
                // Recalculate amount
                if(field_id == 'rate_') {
                    var qty = document.getElementById('woqnty_'+j).value;
                    var rate = document.getElementById('rate_'+j).value;
                    document.getElementById('amount_'+j).value = qty * rate;
                }
            }
        }
    }
}
```

## Dropdown Options

### Trims Groups (from lib_item_group)
```php
$trim_groups = array(
    1 => "Button",
    2 => "Zipper", 
    3 => "Thread",
    4 => "Label",
    5 => "Elastic",
    6 => "Velcro",
    7 => "Interlining",
    8 => "Lining",
    9 => "Poly Bag",
    10 => "Carton"
);
```

### Sensitivity Options
```php
$size_color_sensitive = array(
    0 => "No Sensitivity",
    1 => "As Per Garments Color",
    2 => "As Per Garments Size", 
    3 => "As Per Garments Color & Size",
    4 => "As Per Contrast Color"
);
```

### Pay Mode Options
```php
$pay_mode = array(1=>"Credit",2=>"Import",3=>"In House",4=>"Cash",5=>"Within Group");
```

### Source Options
```php
$source = array(1=>"Abroad",2=>"EPZ",3=>"Non-EPZ");
```

### Currency Options
```php
$currency = array(1=>"Taka",2=>"USD",3=>"EURO",4=>"CHF",5=>"SGD",6=>"Pound",7=>"YEN");
```

## Sample Data Example

### Typical Trims Booking Entry
```
Booking Number: TB-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Buyer: H&M
Supplier: XYZ Trims Ltd.
Booking Date: 2024-01-20
Delivery Date: 2024-03-10
Currency: USD
Exchange Rate: 84.50
Pay Mode: Credit
Source: Non-EPZ
Is Short: No
Attention: Mr. John Smith

Trims Details:
1. PO Number: HM-PO-2024-001
   Country: Bangladesh
   Garment Item: T-Shirt
   Trims Group: Button
   Sensitivity: As Per Garments Color
   UOM: Pcs
   Delivery Date: 2024-03-10
   Required Quantity: 12,000 pcs
   Quantity: 12,000 pcs
   Average Price: $0.05
   Amount: $600.00

2. PO Number: HM-PO-2024-001
   Country: Bangladesh
   Garment Item: T-Shirt
   Trims Group: Thread
   Sensitivity: As Per Garments Color
   UOM: Cone
   Delivery Date: 2024-03-05
   Required Quantity: 50 cones
   Quantity: 50 cones
   Average Price: $2.50
   Amount: $125.00

3. PO Number: HM-PO-2024-001
   Country: Bangladesh
   Garment Item: T-Shirt
   Trims Group: Label
   Sensitivity: No Sensitivity
   UOM: Pcs
   Delivery Date: 2024-03-08
   Required Quantity: 3,000 pcs
   Quantity: 3,000 pcs
   Average Price: $0.08
   Amount: $240.00

Total Booking Value: $965.00
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/TrimsBooking.php
class TrimsBooking extends Model
{
    protected $table = 'wo_booking_mst';
    
    protected $fillable = [
        'booking_no', 'company_id', 'buyer_id', 'job_no',
        'po_break_down_id', 'item_category', 'supplier_id',
        'currency_id', 'exchange_rate', 'pay_mode', 'source',
        'booking_date', 'delivery_date', 'attention', 'remarks',
        'is_short', 'entry_form'
    ];
    
    protected $casts = [
        'booking_date' => 'date',
        'delivery_date' => 'date',
        'exchange_rate' => 'decimal:4',
        'is_short' => 'boolean',
    ];
    
    // Scope for trims bookings
    public function scopeTrims($query) {
        return $query->where('item_category', 4)->where('entry_form', 43);
    }
    
    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }
    
    public function buyer() {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }
    
    public function jobOrder() {
        return $this->belongsTo(JobOrder::class, 'job_no', 'job_no');
    }
    
    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    
    public function bookingDetails() {
        return $this->hasMany(TrimsBookingDetail::class, 'booking_no', 'booking_no');
    }
    
    // Auto-generate booking number
    protected static function boot() {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->booking_no)) {
                $model->booking_no = static::generateBookingNumber($model->company_id);
                $model->item_category = 4; // Trims
                $model->entry_form = 43; // Trims Booking
            }
        });
    }
    
    public static function generateBookingNumber($companyId) {
        $company = Company::find($companyId);
        $prefix = 'TB-' . date('y');
        
        $lastBooking = static::where('company_id', $companyId)
            ->where('item_category', 4)
            ->whereYear('created_at', date('Y'))
            ->orderBy('booking_no_prefix_num', 'desc')
            ->first();
            
        $nextNum = $lastBooking ? $lastBooking->booking_no_prefix_num + 1 : 1;
        
        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/TrimsBookingDetail.php
class TrimsBookingDetail extends Model
{
    protected $table = 'wo_booking_dtls';
    
    protected $fillable = [
        'job_no', 'po_break_down_id', 'pre_cost_fabric_cost_dtls_id',
        'booking_no', 'trim_group', 'description', 'brand_supplier',
        'uom', 'sensitivity', 'wo_qnty', 'exchange_rate', 'rate',
        'amount', 'delivery_date', 'cons_break_down', 'country_id_string'
    ];
    
    protected $casts = [
        'wo_qnty' => 'decimal:4',
        'exchange_rate' => 'decimal:4',
        'rate' => 'decimal:4',
        'amount' => 'decimal:2',
        'delivery_date' => 'date',
    ];
    
    // Relationships
    public function booking() {
        return $this->belongsTo(TrimsBooking::class, 'booking_no', 'booking_no');
    }
    
    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }
    
    public function preCostTrim() {
        return $this->belongsTo(PreCostTrimDetail::class, 'pre_cost_fabric_cost_dtls_id');
    }
    
    public function trimGroup() {
        return $this->belongsTo(ItemGroup::class, 'trim_group');
    }
    
    public function consumptionDetails() {
        return $this->hasMany(TrimsConsumptionDetail::class, 'wo_trim_booking_dtls_id');
    }
    
    // Auto-calculate amount
    protected static function boot() {
        parent::boot();
        
        static::saving(function ($model) {
            $model->amount = $model->wo_qnty * $model->rate;
        });
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/TrimsBookingRequest.php
class TrimsBookingRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_id' => 'required|exists:lib_company,id',
            'buyer_id' => 'required|exists:lib_buyer,id',
            'job_no' => 'required|exists:wo_po_details_master,job_no',
            'booking_date' => 'required|date',
            'delivery_date' => 'required|date|after:booking_date',
            'supplier_id' => 'nullable|exists:lib_supplier,id',
            'currency_id' => 'nullable|integer',
            'exchange_rate' => 'nullable|numeric|min:0.0001',
            'pay_mode' => 'nullable|integer|in:1,2,3,4,5',
            'source' => 'nullable|integer|in:1,2,3',
            'is_short' => 'nullable|boolean',
            
            // Booking details validation
            'booking_details' => 'required|array|min:1',
            'booking_details.*.po_break_down_id' => 'required|exists:wo_po_break_down,id',
            'booking_details.*.trim_group' => 'required|exists:lib_item_group,id',
            'booking_details.*.wo_qnty' => 'required|numeric|min:0.0001',
            'booking_details.*.rate' => 'required|numeric|min:0.0001',
            'booking_details.*.uom' => 'required|integer',
            'booking_details.*.delivery_date' => 'required|date',
        ];
    }
    
    public function messages()
    {
        return [
            'company_id.required' => 'Company Name is required',
            'buyer_id.required' => 'Buyer Name is required',
            'booking_date.required' => 'Booking Date is required',
            'delivery_date.required' => 'Delivery Date is required',
            'delivery_date.after' => 'Delivery Date must be after Booking Date',
            'booking_details.required' => 'At least one trims detail is required',
            'booking_details.*.trim_group.required' => 'Trims Group is required',
            'booking_details.*.wo_qnty.required' => 'Quantity is required',
            'booking_details.*.rate.required' => 'Rate is required',
        ];
    }
}
```

This completes the comprehensive documentation for the Trims Booking sub-module. The documentation includes all form fields, validation rules, database schema, business logic examples, and Laravel migration recommendations with modern implementation patterns.
