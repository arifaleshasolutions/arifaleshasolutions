# Order Management Module - Fabric Booking Sub-module

## Overview
The Fabric Booking module (`fabric_booking.php`) is responsible for creating fabric procurement orders based on pre-cost calculations. It manages fabric requirements, supplier selection, delivery schedules, and booking terms for garment production.

## Form Structure

### Master Form: `fabricbooking_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from fabric_booking.php line 152
form_validation('txt_order_no_id*txt_booking_date','Order No*Booking Date')

// Additional validation from line 117
form_validation('txt_order_no_id*cbo_fabric_natu*cbo_fabric_source','Order No*Fabric Nature*Fabric Source')
```

#### Complete Master Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Booking Number** | `txt_booking_no` | text_boxes | **Yes** | - | readonly | Auto-generated or browse popup |
| **Booking Month** | `cbo_booking_month` | dropdown | **Yes** | - | - | Month selection |
| **Booking Year** | `cbo_booking_year` | dropdown | **Yes** | - | - | Year selection (default: current year) |
| **Fabric Nature** | `cbo_fabric_natu` | dropdown | **Yes** | - | - | Fabric nature (Knit/Woven) |
| **Fabric Source** | `cbo_fabric_source` | dropdown | **Yes** | - | - | Fabric source (Purchase/Production) |
| **Booking Date** | `txt_booking_date` | datepicker | **Yes** | - | onChange="check_exchange_rate()" | Booking creation date |
| **Selected Order No** | `txt_order_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Order selection |
| **Order ID** | `txt_order_no_id` | text_boxes | **Yes** | - | hidden | Order ID reference |
| **Delivery Date** | `txt_delivery_date` | datepicker | No | - | - | Expected delivery date |
| **Pay Mode** | `cbo_pay_mode` | dropdown | No | - | - | Payment mode |
| **Supplier Name** | `cbo_supplier_name` | dropdown | Conditional | - | - | Supplier selection (required if pay mode != 3) |
| **Currency** | `cbo_currency` | dropdown | No | - | - | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | No | - | readonly | Auto-populated exchange rate |
| **Source** | `cbo_source` | dropdown | No | - | - | Source selection |
| **Company Name** | `cbo_company_name` | dropdown | No | - | disabled | Company from order |
| **Buyer Name** | `cbo_buyer_name` | dropdown | No | - | disabled | Buyer from order |
| **Job Number** | `txt_job_no` | text_boxes | No | - | disabled | Job number from order |
| **Attention** | `txt_attention` | text_boxes | No | - | - | Attention/contact person |
| **Booking Percent** | `txt_booking_percent` | text_boxes_numeric | No | - | - | Booking percentage (default: 100) |
| **Collar Excess Cut %** | `txt_colar_excess_percent` | text_boxes_numeric | No | - | - | Collar excess cutting percentage |
| **Cuff Excess Cut %** | `txt_cuff_excess_percent` | text_boxes_numeric | No | - | - | Cuff excess cutting percentage |
| **Ready to Approved** | `cbo_ready_to_approved` | dropdown | No | - | - | Ready for approval flag |
| **Internal Ref No** | `txt_intarnal_ref` | text_boxes | No | - | readonly | Internal reference number |
| **File No** | `txt_file_no` | text_boxes | No | - | readonly | File number |
| **Un-approve Request** | `txt_un_appv_request` | text_boxes | No | - | readonly | Un-approval request |

### Fabric Details Form (Dynamic Table)

#### Fabric Booking Details Fields

| Field Name | HTML ID Pattern | Type | Description |
|------------|-----------------|------|-------------|
| **PO Breakdown ID** | `pobreakdownid_{i}` | hidden | PO breakdown reference |
| **Pre-cost Fabric Cost Details ID** | `precostfabriccostdtlsid_{i}` | hidden | Pre-cost fabric reference |
| **Color Type ID** | `cotaid_{i}` | hidden | Color type reference |
| **Color ID** | `colorid_{i}` | hidden | Color reference |
| **Finish Consumption** | `finscons_{i}` | text_boxes_numeric | Finish fabric consumption |
| **Grey Consumption** | `greycons_{i}` | text_boxes_numeric | Grey fabric consumption |
| **Rate** | `rate_{i}` | text_boxes_numeric | Fabric rate per unit |
| **Amount** | `amount_{i}` | text_boxes_numeric | Total amount |
| **Color Type** | `colortype_{i}` | text_boxes | Color type description |
| **Construction** | `construction_{i}` | text_boxes | Fabric construction |
| **Composition** | `composition_{i}` | text_boxes | Fabric composition |
| **GSM Weight** | `gsmweight_{i}` | text_boxes | GSM weight |
| **Dia Width** | `diawidth_{i}` | text_boxes | Dia width |
| **Process Loss Percent** | `processlosspercent_{i}` | text_boxes_numeric | Process loss percentage |
| **Collar Cuff Percent** | `colarculfpercent_{i}` | text_boxes_numeric | Collar/cuff percentage |
| **Update ID** | `updateid_{i}` | hidden | Update reference ID |

## Database Schema

### Primary Table: `wo_booking_mst` (Booking Master)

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
    item_category INT NOT NULL,
    fabric_source INT NOT NULL,
    currency_id INT,
    exchange_rate DECIMAL(12,4),
    pay_mode INT,
    source INT,
    booking_date DATE NOT NULL,
    delivery_date DATE,
    booking_month INT,
    booking_year INT,
    supplier_id INT,
    attention VARCHAR(500),
    booking_percent DECIMAL(5,2) DEFAULT 100,
    colar_excess_percent DECIMAL(5,2),
    cuff_excess_percent DECIMAL(5,2),
    rmg_process_breakdown TEXT,
    ready_to_approved INT DEFAULT 2,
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
    INDEX idx_booking_date (booking_date)
);
```

### Secondary Table: `wo_booking_dtls` (Booking Details)

```sql
CREATE TABLE wo_booking_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no VARCHAR(100) NOT NULL,
    po_break_down_id INT NOT NULL,
    pre_cost_fabric_cost_dtls_id INT NOT NULL,
    color_size_table_id INT,
    booking_no VARCHAR(100) NOT NULL,
    booking_type INT NOT NULL DEFAULT 1,
    is_short INT NOT NULL DEFAULT 2,
    fabric_color_id INT,
    gmts_color_id INT,
    item_size VARCHAR(100),
    gmts_size VARCHAR(100),
    fin_fab_qnty DECIMAL(12,4),
    grey_fab_qnty DECIMAL(12,4),
    rate DECIMAL(12,4),
    amount DECIMAL(12,2),
    color_type VARCHAR(100),
    construction VARCHAR(500),
    copmposition VARCHAR(500),
    gsm_weight VARCHAR(100),
    dia_width VARCHAR(100),
    process_loss_percent DECIMAL(5,2),
    rmg_qty DECIMAL(12,2),
    responsible_dept INT,
    responsible_person INT,
    reason VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (booking_no) REFERENCES wo_booking_mst(booking_no),
    FOREIGN KEY (pre_cost_fabric_cost_dtls_id) REFERENCES wo_pre_cost_fabric_cost_dtls(id),
    INDEX idx_booking_no (booking_no),
    INDEX idx_job_no (job_no),
    INDEX idx_po_breakdown (po_break_down_id)
);
```

### Related Tables

#### `wo_booking_mst_hstry` - Booking History
```sql
CREATE TABLE wo_booking_mst_hstry (
    id INT PRIMARY KEY AUTO_INCREMENT,
    approved_no INT,
    booking_id INT NOT NULL,
    booking_no VARCHAR(100) NOT NULL,
    company_id INT,
    buyer_id INT,
    job_no VARCHAR(100),
    booking_date DATE,
    supplier_id INT,
    is_approved INT,
    approved_by INT,
    approved_date DATETIME,
    inserted_by INT,
    insert_date DATETIME,
    
    FOREIGN KEY (booking_id) REFERENCES wo_booking_mst(id),
    INDEX idx_booking_id (booking_id),
    INDEX idx_approved_no (approved_no)
);
```

## Business Logic Examples

### 1. Master Form Validation
```javascript
function fnc_fabric_booking(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    if(document.getElementById('id_approved_id').value==1) {
        alert("This booking is approved");
        return;
    }
    
    if (form_validation('txt_order_no_id*txt_booking_date','Order No*Booking Date')==false) {
        return;
    }
    
    // Supplier validation for non-in-house pay modes
    if (document.getElementById('cbo_pay_mode').value!=3 && document.getElementById('cbo_supplier_name').value==0) {
        alert("Select Supplier Name");
        return;
    }
    
    // Check if booking is fully booked
    if(document.getElementById('full_booked').innerHTML=="Full Booked") {
        alert("No Item Found");
        return;
    }
    
    // Prepare data for submission
    var data = "action=save_update_delete&operation="+operation+get_submitted_data_string('txt_order_no_id*cbo_company_name*cbo_buyer_name*txt_job_no*txt_booking_no*cbo_fabric_natu*cbo_fabric_source*cbo_currency*txt_exchange_rate*cbo_pay_mode*txt_booking_date*cbo_booking_month*cbo_supplier_name*txt_attention*txt_delivery_date*cbo_source*cbo_booking_year*txt_booking_percent*txt_colar_excess_percent*txt_cuff_excess_percent*cbo_ready_to_approved*processloss_breck_down*txt_intarnal_ref*txt_file_no',"../../");
}
```

### 2. Fabric Booking Generation
```javascript
function fnc_generate_booking() {
    if (form_validation('txt_order_no_id*cbo_fabric_natu*cbo_fabric_source','Order No*Fabric Nature*Fabric Source')==false) {
        return;
    }
    
    var data = "action=generate_fabric_booking"+get_submitted_data_string('txt_job_no*txt_order_no_id*cbo_fabric_natu*cbo_fabric_source*txt_booking_percent',"../../");
    
    http.open("POST","requires/fabric_booking_controller.php",true);
    http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
    http.send(data);
    http.onreadystatechange = fnc_generate_booking_reponse;
}

function fnc_generate_booking_reponse() {
    if(http.readyState == 4) {
        document.getElementById('booking_list_view').innerHTML = http.responseText;
    }
}
```

### 3. Fabric Details Form Validation
```javascript
function fnc_fabric_booking_dtls(operation) {
    if(document.getElementById('id_approved_id').value==1) {
        alert("This booking is approved");
        return;
    }
    
    var row_num = $('#tbl_fabric_booking tr').length;
    var data_all = "";
    
    for (var i=1; i<=row_num; i++) {
        if (form_validation('txt_order_no_id*txt_booking_date*txt_booking_no','Order No*Booking Date*Booking No')==false) {
            return;
        }
        
        data_all = data_all + get_submitted_data_string('txt_booking_no*txt_job_no*selected_id_for_delete*pobreakdownid_'+i+'*precostfabriccostdtlsid_'+i+'*cotaid_'+i+'*colorid_'+i+'*finscons_'+i+'*greycons_'+i+'*rate_'+i+'*amount_'+i+'*colortype_'+i+'*construction_'+i+'*composition_'+i+'*gsmweight_'+i+'*diawidth_'+i+'*processlosspercent_'+i+'*colarculfpercent_'+i+'*updateid_'+i,"../../",i);
    }
    
    var data = "action=save_update_delete_dtls&operation="+operation+'&total_row='+row_num+data_all;
}
```

### 4. Exchange Rate Check
```javascript
function check_exchange_rate() {
    var cbo_currercy = $('#cbo_currency').val();
    var booking_date = $('#txt_booking_date').val();
    var response = return_global_ajax_value(cbo_currercy+"**"+booking_date, 'check_conversion_rate', '', 'requires/fabric_booking_controller');
    var response = response.split("_");
    $('#txt_exchange_rate').val(response[1]);
}
```

### 5. Collar/Cuff Percentage Copy Function
```javascript
function copy_colarculfpercent(count) {
    var rowCount = $('#tbl_fabric_booking tr').length;
    var bodypartid = document.getElementById('bodypartid_'+count).value;
    var gmtssizeid = document.getElementById('gmtssizeid_'+count).value;
    var colarculfpercent = document.getElementById('colarculfpercent_'+count).value;
    
    for(var j=count; j<=rowCount; j++) {
        // Apply to collar (2) and cuff (3) body parts
        if(document.getElementById('bodypartid_'+j).value==2 || document.getElementById('bodypartid_'+j).value==3) {
            if(gmtssizeid == document.getElementById('gmtssizeid_'+j).value) {
                document.getElementById('colarculfpercent_'+j).value = colarculfpercent;
            }
        }
    }
}
```

## Dropdown Options

### Fabric Nature Options
```php
$item_category = array(2=>"Knit Fabric",3=>"Woven Fabric");
```

### Fabric Source Options
```php
$fabric_source = array(1=>"Production",2=>"Purchase",3=>"Buyer Supplied");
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

### Typical Fabric Booking Entry
```
Booking Number: FB-24-001 (Auto-generated)
Booking Month: January
Booking Year: 2024
Fabric Nature: Woven Fabric
Fabric Source: Purchase
Booking Date: 2024-01-20
Selected Order: HM-PO-2024-001
Delivery Date: 2024-03-15
Pay Mode: Credit
Supplier: ABC Textile Mills Ltd.
Currency: USD
Exchange Rate: 84.50
Booking Percent: 100%
Collar Excess Cut: 5%
Cuff Excess Cut: 3%

Fabric Details:
1. Construction: 100% Cotton Twill
   Composition: Cotton 100%
   GSM: 220
   Dia Width: 58"
   Color: Navy Blue
   Finish Consumption: 2.5 yards/pcs
   Grey Consumption: 2.8 yards/pcs
   Process Loss: 12%
   Rate: $3.25/yard
   Amount: $8.75

2. Construction: Cotton Poplin
   Composition: Cotton 100%
   GSM: 140
   Dia Width: 60"
   Color: White
   Finish Consumption: 1.8 yards/pcs
   Grey Consumption: 2.0 yards/pcs
   Process Loss: 10%
   Rate: $2.80/yard
   Amount: $5.60

Total Booking Value: $14.35 per piece
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/FabricBooking.php
class FabricBooking extends Model
{
    protected $table = 'wo_booking_mst';
    
    protected $fillable = [
        'booking_no', 'company_id', 'buyer_id', 'job_no',
        'po_break_down_id', 'item_category', 'fabric_source',
        'currency_id', 'exchange_rate', 'pay_mode', 'source',
        'booking_date', 'delivery_date', 'booking_month', 'booking_year',
        'supplier_id', 'attention', 'booking_percent',
        'colar_excess_percent', 'cuff_excess_percent',
        'ready_to_approved'
    ];
    
    protected $casts = [
        'booking_date' => 'date',
        'delivery_date' => 'date',
        'exchange_rate' => 'decimal:4',
        'booking_percent' => 'decimal:2',
        'colar_excess_percent' => 'decimal:2',
        'cuff_excess_percent' => 'decimal:2',
    ];
    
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
        return $this->hasMany(FabricBookingDetail::class, 'booking_no', 'booking_no');
    }
    
    // Auto-generate booking number
    protected static function boot() {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->booking_no)) {
                $model->booking_no = static::generateBookingNumber($model->company_id, $model->booking_year);
            }
        });
    }
    
    public static function generateBookingNumber($companyId, $year) {
        $company = Company::find($companyId);
        $prefix = 'FB-' . substr($year, -2);
        
        $lastBooking = static::where('company_id', $companyId)
            ->where('booking_year', $year)
            ->orderBy('booking_no_prefix_num', 'desc')
            ->first();
            
        $nextNum = $lastBooking ? $lastBooking->booking_no_prefix_num + 1 : 1;
        
        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/FabricBookingDetail.php
class FabricBookingDetail extends Model
{
    protected $table = 'wo_booking_dtls';
    
    protected $fillable = [
        'job_no', 'po_break_down_id', 'pre_cost_fabric_cost_dtls_id',
        'booking_no', 'fabric_color_id', 'gmts_color_id',
        'fin_fab_qnty', 'grey_fab_qnty', 'rate', 'amount',
        'color_type', 'construction', 'copmposition',
        'gsm_weight', 'dia_width', 'process_loss_percent',
        'rmg_qty', 'responsible_dept', 'responsible_person', 'reason'
    ];
    
    protected $casts = [
        'fin_fab_qnty' => 'decimal:4',
        'grey_fab_qnty' => 'decimal:4',
        'rate' => 'decimal:4',
        'amount' => 'decimal:2',
        'process_loss_percent' => 'decimal:2',
        'rmg_qty' => 'decimal:2',
    ];
    
    // Relationships
    public function booking() {
        return $this->belongsTo(FabricBooking::class, 'booking_no', 'booking_no');
    }
    
    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }
    
    public function preCostFabric() {
        return $this->belongsTo(PreCostFabricDetail::class, 'pre_cost_fabric_cost_dtls_id');
    }
    
    // Auto-calculate amount
    protected static function boot() {
        parent::boot();
        
        static::saving(function ($model) {
            $model->amount = $model->fin_fab_qnty * $model->rate;
            
            // Calculate grey quantity with process loss
            if ($model->process_loss_percent > 0) {
                $model->grey_fab_qnty = $model->fin_fab_qnty + (($model->fin_fab_qnty * $model->process_loss_percent) / 100);
            } else {
                $model->grey_fab_qnty = $model->fin_fab_qnty;
            }
        });
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/FabricBookingRequest.php
class FabricBookingRequest extends FormRequest
{
    public function rules()
    {
        return [
            'job_no' => 'required|exists:wo_po_details_master,job_no',
            'po_break_down_id' => 'required',
            'item_category' => 'required|integer|in:2,3',
            'fabric_source' => 'required|integer|in:1,2,3',
            'booking_date' => 'required|date',
            'booking_month' => 'required|integer|between:1,12',
            'booking_year' => 'required|integer|min:2020',
            'supplier_id' => 'required_unless:pay_mode,3|exists:lib_supplier,id',
            'currency_id' => 'nullable|integer',
            'exchange_rate' => 'nullable|numeric|min:0.0001',
            'pay_mode' => 'nullable|integer|in:1,2,3,4,5',
            'booking_percent' => 'nullable|numeric|min:0|max:100',
            'colar_excess_percent' => 'nullable|numeric|min:0|max:100',
            'cuff_excess_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_date' => 'nullable|date|after:booking_date',
            
            // Booking details validation
            'booking_details' => 'required|array|min:1',
            'booking_details.*.pre_cost_fabric_cost_dtls_id' => 'required|exists:wo_pre_cost_fabric_cost_dtls,id',
            'booking_details.*.fin_fab_qnty' => 'required|numeric|min:0.0001',
            'booking_details.*.rate' => 'required|numeric|min:0.0001',
            'booking_details.*.process_loss_percent' => 'nullable|numeric|min:0|max:100',
        ];
    }
    
    public function messages()
    {
        return [
            'job_no.required' => 'Job Number is required',
            'po_break_down_id.required' => 'Order selection is required',
            'item_category.required' => 'Fabric Nature is required',
            'fabric_source.required' => 'Fabric Source is required',
            'booking_date.required' => 'Booking Date is required',
            'supplier_id.required_unless' => 'Supplier is required for external pay modes',
            'booking_details.required' => 'At least one fabric detail is required',
            'booking_details.*.fin_fab_qnty.required' => 'Finish fabric quantity is required',
            'booking_details.*.rate.required' => 'Rate is required',
        ];
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/FabricBookingController.php
class FabricBookingController extends Controller
{
    public function create()
    {
        $companies = Company::active()->get();
        $fabricNatures = config('constants.item_category');
        $fabricSources = config('constants.fabric_source');
        $payModes = config('constants.pay_mode');
        $currencies = config('constants.currency');
        
        return view('bookings.fabric-bookings.create', compact(
            'companies', 'fabricNatures', 'fabricSources', 'payModes', 'currencies'
        ));
    }
    
    public function generateBooking(Request $request)
    {
        $request->validate([
            'job_no' => 'required',
            'po_break_down_id' => 'required',
            'item_category' => 'required',
            'fabric_source' => 'required',
            'booking_percent' => 'nullable|numeric|min:0|max:100'
        ]);
        
        $bookingPercent = $request->booking_percent ?? 100;
        
        // Get fabric requirements from pre-cost
        $fabricDetails = PreCostFabricDetail::where('job_no', $request->job_no)
            ->with(['bodyPart', 'colorType', 'fabricDescription'])
            ->get();
            
        $bookingData = [];
        foreach ($fabricDetails as $fabric) {
            $requiredQty = ($fabric->avg_cons * $bookingPercent) / 100;
            
            $bookingData[] = [
                'pre_cost_fabric_cost_dtls_id' => $fabric->id,
                'body_part' => $fabric->bodyPart->body_part_full_name,
                'construction' => $fabric->construction,
                'composition' => $fabric->composition,
                'gsm_weight' => $fabric->gsm_weight,
                'dia_width' => $fabric->dia_width,
                'color_type' => $fabric->colorType->color_type_name,
                'fin_fab_qnty' => $requiredQty,
                'rate' => $fabric->rate,
                'amount' => $requiredQty * $fabric->rate,
                'process_loss_percent' => $fabric->avg_process_loss,
            ];
        }
        
        return response()->json(['booking_data' => $bookingData]);
    }
    
    public function store(FabricBookingRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create fabric booking
            $booking = FabricBooking::create($request->validated());
            
            // Create booking details
            foreach ($request->booking_details as $detail) {
                $detail['booking_no'] = $booking->booking_no;
                $detail['job_no'] = $booking->job_no;
                $booking->bookingDetails()->create($detail);
            }
            
            DB::commit();
            return response()->json([
                'success' => true,
                'booking_no' => $booking->booking_no,
                'message' => 'Fabric booking created successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    
    public function getExchangeRate($currency, $date)
    {
        $exchangeRate = ExchangeRate::where('currency_id', $currency)
            ->where('conversion_date', '<=', $date)
            ->orderBy('conversion_date', 'desc')
            ->first();
            
        return response()->json([
            'rate' => $exchangeRate ? $exchangeRate->conversion_rate : 1
        ]);
    }
}
```

This completes the comprehensive documentation for the Fabric Booking sub-module. The documentation includes all form fields, validation rules, database schema, business logic examples, and Laravel migration recommendations with modern implementation patterns.
