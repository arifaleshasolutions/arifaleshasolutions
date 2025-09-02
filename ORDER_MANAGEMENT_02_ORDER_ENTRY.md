# Order Management Module - Order Entry Sub-module

## Overview
The Order Entry module (`woven_order_entry.php`) is the core module for creating and managing garment orders. It consists of two main forms: the Master Form for job/order header information and the Details Form for individual PO (Purchase Order) entries with color/size breakdown functionality.

## Form Structure

### Master Form: `orderentry_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from woven_order_entry.php line 195
form_validation('cbo_company_name*cbo_location_name*cbo_buyer_name*txt_style_ref*cbo_product_department*txt_item_catgory*cbo_dealing_merchant*cbo_packing*item_id*tot_smv_qnty','Company Name*Location Name*Buyer Name*Style Ref*Product Department*Item Catagory*Dealing Merchant*Packing*Item Details*SMV')
```

#### Complete Master Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Job Number** | `txt_job_no` | text_boxes | No | - | readonly | Auto-generated or browse popup |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange triggers multiple loads | Company selection |
| **Location Name** | `cbo_location_name` | dropdown | **Yes** | - | - | Location selection (loaded based on company) |
| **Buyer Name** | `cbo_buyer_name` | dropdown | **Yes** | - | - | Buyer selection (loaded based on company) |
| **Style Reference** | `txt_style_ref` | text_boxes | **Yes** | - | readonly, onDblClick popup | Style reference from quotation |
| **Style Description** | `txt_style_description` | text_boxes | No | - | - | Style description |
| **Product Department** | `cbo_product_department` | dropdown | **Yes** | - | onChange="sub_dept_load()" | Product department selection |
| **Product Code** | `txt_product_code` | text_boxes | No | 10 chars | maxlength="10" | Product code |
| **Sub Department** | `cbo_sub_dept` | dropdown | No | - | - | Sub department (loaded based on product dept) |
| **Currency** | `cbo_currercy` | dropdown | No | - | - | Currency selection |
| **Repeat Number** | `txt_repeat_no` | text_boxes | No | - | - | Repeat order number |
| **Region** | `cbo_region` | dropdown | No | - | - | Region selection |
| **Product Category** | `txt_item_catgory` | dropdown | **Yes** | - | - | Product category selection |
| **Team Leader** | `cbo_team_leader` | dropdown | **Yes** | - | onChange loads merchants | Team leader selection |
| **Dealing Merchant** | `cbo_dealing_merchant` | dropdown | **Yes** | - | - | Dealing merchant (loaded based on team leader) |
| **Factory Merchant** | `cbo_factory_merchant` | dropdown | No | - | - | Factory merchant (loaded based on team leader) |
| **Remarks** | `txt_remarks` | text_boxes | No | - | - | General remarks |
| **Ship Mode** | `cbo_ship_mode` | dropdown | No | - | - | Shipment mode |
| **Order UOM** | `cbo_order_uom` | dropdown | **Yes** | - | - | Unit of measurement |
| **SMV** | `tot_smv_qnty` | text_boxes_numeric | **Yes** | - | readonly | Standard minute value |
| **Packing** | `cbo_packing` | dropdown | **Yes** | - | - | Packing type |
| **Season** | `txt_season` | text_boxes | No | - | - | Season information |
| **Agent** | `cbo_agent` | dropdown | No | - | - | Agent selection (loaded based on company) |
| **Client** | `cbo_client` | dropdown | No | - | - | Client selection |

### PO Details Form: `orderdetailsentry_2`

#### PO Header Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Order Status** | `cbo_order_status` | dropdown | **Yes** | Confirmed/Projected status |
| **PO Number** | `txt_po_no` | text_boxes | **Yes** | Purchase order number |
| **PO Received Date** | `txt_po_received_date` | datepicker | **Yes** | Date PO was received |
| **Public Shipment Date** | `txt_pub_shipment_date` | datepicker | **Yes** | Public shipment date |
| **Original Shipment Date** | `txt_org_shipment_date` | datepicker | **Yes** | Original shipment date |
| **Factory Received Date** | `txt_factory_rec_date` | datepicker | No | Factory received date |
| **PO Quantity** | `txt_po_quantity` | text_boxes_numeric | **Yes** | Total PO quantity |
| **Average Price** | `txt_avg_price` | text_boxes_numeric | **Yes** | Average unit price |
| **Amount** | `txt_amount` | text_boxes_numeric | No | Total amount (auto-calculated) |
| **Excess Cut %** | `txt_excess_cut` | text_boxes_numeric | No | Excess cutting percentage |
| **Plan Cut** | `txt_plan_cut` | text_boxes_numeric | No | Planned cutting quantity |
| **Status** | `cbo_status` | dropdown | No | Active/Inactive status |

#### Additional PO Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Projected PO** | `cbo_projected_po` | dropdown | Projected PO reference |
| **TNA Task** | `cbo_tna_task` | dropdown | Time and Action task |
| **Internal Ref/Grouping** | `txt_grouping` | text_boxes | Internal reference |
| **Delay For** | `cbo_delay_for` | dropdown | Delay reason |
| **Packing (PO Level)** | `cbo_packing_po_level` | dropdown | PO level packing |
| **Details Remarks** | `txt_details_remark` | text_boxes | PO specific remarks |

## Database Schema

### Primary Table: `wo_po_details_master` (Job Master)

```sql
CREATE TABLE wo_po_details_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    garments_nature INT NOT NULL,
    quotation_id INT,
    job_no VARCHAR(100) NOT NULL UNIQUE,
    job_no_prefix VARCHAR(100),
    job_no_prefix_num INT,
    company_name INT NOT NULL,
    buyer_name INT NOT NULL,
    location_name INT NOT NULL,
    style_ref_no VARCHAR(100) NOT NULL,
    style_description VARCHAR(200),
    product_dept INT NOT NULL,
    product_code VARCHAR(10),
    pro_sub_dep INT,
    currency_id INT,
    agent_name INT,
    client_id INT,
    order_repeat_no VARCHAR(100),
    region INT,
    product_category INT NOT NULL,
    team_leader INT NOT NULL,
    dealing_marchant INT NOT NULL,
    factory_marchant INT,
    packing INT NOT NULL,
    remarks VARCHAR(500),
    ship_mode INT,
    order_uom INT NOT NULL,
    gmts_item_id TEXT,
    set_break_down TEXT,
    total_set_qnty DECIMAL(12,2),
    set_smv DECIMAL(10,2) NOT NULL,
    season VARCHAR(100),
    job_quantity DECIMAL(12,2),
    avg_unit_price DECIMAL(10,4),
    total_price DECIMAL(12,2),
    job_insert_date DATE,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0
);
```

### Secondary Table: `wo_po_break_down` (PO Details)

```sql
CREATE TABLE wo_po_break_down (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no_mst VARCHAR(100) NOT NULL,
    is_confirmed INT NOT NULL,
    po_number VARCHAR(100) NOT NULL,
    po_received_date DATE NOT NULL,
    pub_shipment_date DATE NOT NULL,
    shipment_date DATE NOT NULL,
    factory_received_date DATE,
    po_quantity DECIMAL(12,2) NOT NULL,
    unit_price DECIMAL(10,4) NOT NULL,
    original_avg_price DECIMAL(10,4),
    po_total_price DECIMAL(12,2) NOT NULL,
    excess_cut DECIMAL(5,2),
    plan_cut DECIMAL(12,2),
    details_remarks VARCHAR(500),
    delay_for INT,
    packing INT,
    grouping VARCHAR(100),
    projected_po_id INT,
    tna_task_from_upto INT,
    t_year INT,
    t_month INT,
    original_po_qty DECIMAL(12,2),
    file_no VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no_mst) REFERENCES wo_po_details_master(job_no),
    INDEX idx_job_no (job_no_mst),
    INDEX idx_po_number (po_number)
);
```

### Color Size Breakdown Table: `wo_po_color_size_breakdown`

```sql
CREATE TABLE wo_po_color_size_breakdown (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_break_down_id INT NOT NULL,
    job_no_mst VARCHAR(100) NOT NULL,
    color_mst_id INT,
    size_mst_id INT,
    item_mst_id INT,
    article_number VARCHAR(100),
    item_number_id INT,
    country_id INT,
    country_ship_date DATE,
    color_number_id INT NOT NULL,
    size_number_id INT NOT NULL,
    order_quantity DECIMAL(12,2) NOT NULL,
    order_rate DECIMAL(10,4),
    order_total DECIMAL(12,2),
    excess_cut_perc DECIMAL(5,2),
    plan_cut_qnty DECIMAL(12,2),
    country_remarks VARCHAR(500),
    country_type INT,
    packing INT,
    cutup_date DATE,
    cutup INT,
    color_order INT,
    size_order INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (job_no_mst) REFERENCES wo_po_details_master(job_no),
    INDEX idx_po_breakdown (po_break_down_id),
    INDEX idx_job_no (job_no_mst),
    INDEX idx_color_size (color_number_id, size_number_id)
);
```

## Business Logic Examples

### 1. Master Form Validation
```javascript
function fnc_order_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    // Check for booking approval status
    var booking_no_with_approvet_status = return_global_ajax_value(document.getElementById('txt_job_no').value, 'booking_no_with_approved_status', '', 'requires/woven_order_entry_controller');
    var booking_no_with_approvet_status_arr = booking_no_with_approvet_status.split("_");
    
    if(trim(booking_no_with_approvet_status_arr[1]) != "") {
        var al_magg = " Main Fabric Un-Approved Booking No " + booking_no_with_approvet_status_arr[1] + " Found\n If you update this job\n You have to update color size break down, Pre-cost and booking against this Job ";
        var r = confirm(al_magg);
        if(r == false) {
            return;
        }
    }
    
    // Main validation
    if (form_validation('cbo_company_name*cbo_location_name*cbo_buyer_name*txt_style_ref*cbo_product_department*txt_item_catgory*cbo_dealing_merchant*cbo_packing*item_id*tot_smv_qnty','Company Name*Location Name*Buyer Name*Style Ref*Product Department*Item Catagory*Dealing Merchant*Packing*Item Details*SMV')==false) {
        return;
    }
    
    // Prepare data for submission
    var data = "action=save_update_delete_mst&operation="+operation+get_submitted_data_string('txt_job_no*garments_nature*cbo_company_name*cbo_location_name*cbo_buyer_name*txt_style_ref*txt_style_description*cbo_product_department*txt_product_code*cbo_sub_dept*cbo_currercy*cbo_agent*cbo_client*txt_repeat_no*cbo_region*txt_item_catgory*cbo_team_leader*cbo_dealing_merchant*cbo_packing*txt_remarks*cbo_ship_mode*cbo_order_uom*item_id*set_breck_down*tot_set_qnty*tot_smv_qnty*txt_quotation_id*update_id*txt_season*cbo_factory_merchant',"../../");
}
```

### 2. PO Details Form Validation
```javascript
function fnc_order_entry_details(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    if(form_validation('txt_po_no*txt_po_received_date*txt_pub_shipment_date*txt_org_shipment_date*txt_po_quantity*txt_avg_price','PO No*PO Received Date*Pub Shipment Date*Org. Shipment Date*PO Quantity*Avg Price')==false) {
        return;
    }
    
    // Date validation
    var current_date = '<? echo date("d-m-Y"); ?>';
    if(date_compare($('#txt_po_received_date').val(), current_date)==false) {
        alert("PO Received Date Can not Be Greater Than Current Date");
        return;
    }
    
    // Quantity validation
    if(document.getElementById('txt_po_quantity').value*1 <= 0) {
        alert("PO Quantity Should be Greater Than Zero");
        $('#txt_po_quantity').focus();
        return;
    }
    
    // Price validation
    if(document.getElementById('txt_avg_price').value*1 <= 0) {
        alert("Price Should be Greater Than Zero");
        $('#txt_avg_price').focus();
        return;
    }
}
```

### 3. Color Size Breakdown Popup
```javascript
function open_color_size_popup(page_link, title) {
    if(document.getElementById('txt_job_no').value == "") {
        alert("Save The Job First");
        return;
    }
    
    if(document.getElementById('txt_po_quantity').value == "") {
        alert("Fill up PO Quantity");
        return;
    }
    
    var page_link = page_link + "&txt_job_no=" + document.getElementById('txt_job_no').value + "&txt_po_break_down_id=" + document.getElementById('update_id_details').value + "&txt_po_quantity=" + document.getElementById('txt_po_quantity').value + "&cbo_buyer_name=" + document.getElementById('cbo_buyer_name').value;
    
    emailwindow = dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=1200px,height=450px,center=1,resize=1,scrolling=0','../')
    emailwindow.onclose = function() {
        var theform = this.contentDoc.forms[0];
        var color_size_break_down = this.contentDoc.getElementById("color_size_break_down");
        if (color_size_break_down.value != "") {
            document.getElementById('color_size_break_down').value = color_size_break_down.value;
        }
    }
}
```

### 4. Excess Cut Calculation
```javascript
function set_excess_cut(po_qty, excess_cut_per) {
    po_qty = po_qty*1;
    excess_cut_per = excess_cut_per*1;
    
    var plan_cut = po_qty + ((excess_cut_per*po_qty)/100);
    document.getElementById('txt_plan_cut').value = plan_cut;
}
```

### 5. Amount Calculation
```javascript
// Auto-calculation on price change
onBlur="math_operation('txt_amount', 'txt_avg_price*txt_po_quantity', '*','',{dec_type:1,comma:0,currency:document.getElementById('cbo_currercy').value})"
```

## Dropdown Options

### Order Status Options
```php
$order_status = array(1=>"Confirmed",2=>"Projected");
```

### Ship Mode Options
```php
$shipment_mode = array(1=>"Sea",2=>"Air",3=>"Road",4=>"Train");
```

### Packing Options
```php
$packing = array(1=>"Carton",2=>"Poly Bag",3=>"Hanger",4=>"Flat Pack");
```

### Product Department Options
```php
$product_dept = array(1=>"Mens",2=>"Ladies",3=>"Kids",4=>"Baby",5=>"Infant");
```

### Region Options
```php
$region = array(1=>"Asia",2=>"Europe",3=>"America",4=>"Africa",5=>"Australia");
```

### Product Category Options
```php
$product_category = array(1=>"Knit Garments",2=>"Woven Garments",3=>"Sweater",4=>"Lingerie");
```

## Color Size Breakdown Functionality

### Color Size Matrix Structure
The system supports a comprehensive color-size breakdown with the following features:

1. **Dynamic Matrix Generation**: Creates a matrix based on selected colors and sizes
2. **Quantity Distribution**: Allows quantity allocation per color/size combination
3. **Country-wise Breakdown**: Supports multiple countries per PO
4. **Article Number Management**: Handles article numbers for each combination
5. **Excess Cut Calculation**: Automatic plan cut calculation based on excess percentage

### Sample Color Size Matrix
```
PO: FAL-24-001, Quantity: 1200 pcs

Colors: Red, Blue, Navy
Sizes: S, M, L, XL

Matrix:
        S    M    L   XL  Total
Red    80  120  160  120   480
Blue   60   90  120   90   360  
Navy   60   90  120   90   360
Total 200  300  400  300  1200
```

## Sample Data Example

### Typical Order Entry
```
Job Number: FAL-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Location: Dhaka Factory
Buyer: H&M
Style Reference: HM-SS24-T001
Style Description: Men's Basic Crew Neck T-Shirt
Product Department: Mens
Product Code: MBT001
Currency: USD
Product Category: Knit Garments
Team Leader: John Smith
Dealing Merchant: Jane Doe
Packing: Poly Bag
Order UOM: Pcs
SMV: 8.5
Season: Spring/Summer 2024

PO Details:
PO Number: HM-PO-2024-001
Order Status: Confirmed
PO Received Date: 2024-01-15
Public Shipment Date: 2024-04-15
Original Shipment Date: 2024-04-10
PO Quantity: 5000 pcs
Average Price: $3.25
Amount: $16,250.00
Excess Cut: 5%
Plan Cut: 5,250 pcs

Color Size Breakdown:
- Red: S(200), M(300), L(400), XL(300) = 1200 pcs
- Navy: S(150), M(250), L(350), XL(250) = 1000 pcs
- White: S(200), M(400), L(500), XL(300) = 1400 pcs
- Black: S(150), M(250), L(350), XL(250) = 1000 pcs
- Grey: S(100), M(150), L(200), XL(150) = 600 pcs
Total: 6200 pcs (includes excess cut)
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/JobOrder.php
class JobOrder extends Model
{
    protected $table = 'wo_po_details_master';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'garments_nature', 'quotation_id', 'job_no', 'company_name',
        'buyer_name', 'location_name', 'style_ref_no', 'style_description',
        'product_dept', 'product_code', 'pro_sub_dep', 'currency_id',
        'agent_name', 'client_id', 'order_repeat_no', 'region',
        'product_category', 'team_leader', 'dealing_marchant',
        'factory_marchant', 'packing', 'remarks', 'ship_mode',
        'order_uom', 'gmts_item_id', 'set_break_down', 'total_set_qnty',
        'set_smv', 'season'
    ];
    
    protected $casts = [
        'total_set_qnty' => 'decimal:2',
        'set_smv' => 'decimal:2',
        'avg_unit_price' => 'decimal:4',
        'total_price' => 'decimal:2',
        'job_insert_date' => 'date',
    ];
    
    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_name');
    }
    
    public function buyer() {
        return $this->belongsTo(Buyer::class, 'buyer_name');
    }
    
    public function location() {
        return $this->belongsTo(Location::class, 'location_name');
    }
    
    public function poBreakdowns() {
        return $this->hasMany(PoBreakdown::class, 'job_no_mst', 'job_no');
    }
    
    public function quotation() {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }
    
    // Auto-generate job number
    protected static function boot() {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->job_no)) {
                $model->job_no = static::generateJobNumber($model->company_name);
            }
        });
    }
    
    public static function generateJobNumber($companyId) {
        $company = Company::find($companyId);
        $prefix = $company->company_short_name ?? 'JOB';
        $year = date('y');
        
        $lastJob = static::where('company_name', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('job_no_prefix_num', 'desc')
            ->first();
            
        $nextNum = $lastJob ? $lastJob->job_no_prefix_num + 1 : 1;
        
        return $prefix . '-' . $year . '-' . str_pad($nextNum, 5, '0', STR_PAD_LEFT);
    }
}

// app/Models/PoBreakdown.php
class PoBreakdown extends Model
{
    protected $table = 'wo_po_break_down';
    
    protected $fillable = [
        'job_no_mst', 'is_confirmed', 'po_number', 'po_received_date',
        'pub_shipment_date', 'shipment_date', 'factory_received_date',
        'po_quantity', 'unit_price', 'po_total_price', 'excess_cut',
        'plan_cut', 'details_remarks', 'delay_for', 'packing',
        'grouping', 'projected_po_id', 'tna_task_from_upto', 'file_no'
    ];
    
    protected $casts = [
        'po_received_date' => 'date',
        'pub_shipment_date' => 'date',
        'shipment_date' => 'date',
        'factory_received_date' => 'date',
        'po_quantity' => 'decimal:2',
        'unit_price' => 'decimal:4',
        'po_total_price' => 'decimal:2',
        'excess_cut' => 'decimal:2',
        'plan_cut' => 'decimal:2',
    ];
    
    // Relationships
    public function jobOrder() {
        return $this->belongsTo(JobOrder::class, 'job_no_mst', 'job_no');
    }
    
    public function colorSizeBreakdowns() {
        return $this->hasMany(ColorSizeBreakdown::class, 'po_break_down_id');
    }
    
    // Auto-calculate amount
    protected static function boot() {
        parent::boot();
        
        static::saving(function ($model) {
            $model->po_total_price = $model->po_quantity * $model->unit_price;
            
            if ($model->excess_cut > 0) {
                $model->plan_cut = $model->po_quantity + (($model->excess_cut * $model->po_quantity) / 100);
            } else {
                $model->plan_cut = $model->po_quantity;
            }
        });
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/JobOrderRequest.php
class JobOrderRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_name' => 'required|exists:lib_company,id',
            'location_name' => 'required|exists:lib_location,id',
            'buyer_name' => 'required|exists:lib_buyer,id',
            'style_ref_no' => 'required|string|max:100',
            'product_dept' => 'required|integer',
            'product_category' => 'required|integer',
            'team_leader' => 'required|exists:lib_marketing_team,id',
            'dealing_marchant' => 'required|exists:lib_mkt_team_member_info,id',
            'packing' => 'required|integer',
            'order_uom' => 'required|integer',
            'set_smv' => 'required|numeric|min:0.01',
            'gmts_item_id' => 'required',
            'set_break_down' => 'required',
            'total_set_qnty' => 'required|numeric|min:0.01',
            
            // PO Details validation
            'po_details' => 'required|array|min:1',
            'po_details.*.po_number' => 'required|string|max:100|unique:wo_po_break_down,po_number',
            'po_details.*.is_confirmed' => 'required|integer|in:1,2',
            'po_details.*.po_received_date' => 'required|date',
            'po_details.*.pub_shipment_date' => 'required|date|after:po_received_date',
            'po_details.*.shipment_date' => 'required|date',
            'po_details.*.po_quantity' => 'required|numeric|min:1',
            'po_details.*.unit_price' => 'required|numeric|min:0.01',
            'po_details.*.excess_cut' => 'nullable|numeric|min:0|max:100',
        ];
    }
    
    public function messages()
    {
        return [
            'company_name.required' => 'Company Name is required',
            'location_name.required' => 'Location Name is required',
            'buyer_name.required' => 'Buyer Name is required',
            'style_ref_no.required' => 'Style Reference is required',
            'product_dept.required' => 'Product Department is required',
            'product_category.required' => 'Product Category is required',
            'team_leader.required' => 'Team Leader is required',
            'dealing_marchant.required' => 'Dealing Merchant is required',
            'packing.required' => 'Packing is required',
            'order_uom.required' => 'Order UOM is required',
            'set_smv.required' => 'SMV is required',
            'po_details.required' => 'At least one PO is required',
            'po_details.*.po_number.required' => 'PO Number is required',
            'po_details.*.po_number.unique' => 'PO Number must be unique',
            'po_details.*.po_quantity.min' => 'PO Quantity must be greater than 0',
            'po_details.*.unit_price.min' => 'Unit Price must be greater than 0',
        ];
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/JobOrderController.php
class JobOrderController extends Controller
{
    public function create()
    {
        $companies = Company::active()->get();
        $productDepts = config('constants.product_dept');
        $productCategories = config('constants.product_category');
        $packingTypes = config('constants.packing');
        $orderStatuses = config('constants.order_status');
        $shipModes = config('constants.shipment_mode');
        
        return view('orders.job-orders.create', compact(
            'companies', 'productDepts', 'productCategories', 
            'packingTypes', 'orderStatuses', 'shipModes'
        ));
    }
    
    public function store(JobOrderRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create job order
            $jobOrder = JobOrder::create($request->validated());
            
            // Create PO breakdowns
            foreach ($request->po_details as $poData) {
                $poData['job_no_mst'] = $jobOrder->job_no;
                $poBreakdown = $jobOrder->poBreakdowns()->create($poData);
                
                // Create color size breakdowns if provided
                if (isset($poData['color_size_breakdown'])) {
                    foreach ($poData['color_size_breakdown'] as $colorSizeData) {
                        $colorSizeData['po_break_down_id'] = $poBreakdown->id;
                        $colorSizeData['job_no_mst'] = $jobOrder->job_no;
                        ColorSizeBreakdown::create($colorSizeData);
                    }
                }
            }
            
            DB::commit();
            return response()->json([
                'success' => true, 
                'job_no' => $jobOrder->job_no,
                'message' => 'Job Order created successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage()
            ], 422);
        }
    }
    
    public function getLocations($companyId)
    {
        $locations = Location::where('company_id', $companyId)
            ->where('status_active', 1)
            ->get(['id', 'location_name']);
            
        return response()->json($locations);
    }
    
    public function getBuyers($companyId)
    {
        $buyers = Buyer::whereHas('companies', function($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })->where('status_active', 1)->get(['id', 'buyer_name']);
        
        return response()->json($buyers);
    }
    
    public function getTeamMembers($teamLeaderId)
    {
        $members = TeamMember::where('team_id', $teamLeaderId)
            ->where('status_active', 1)
            ->get(['id', 'team_member_name']);
            
        return response()->json($members);
    }
}
```

This completes the comprehensive documentation for the Order Entry sub-module. The documentation includes all form fields, validation rules, database schema, business logic examples, and Laravel migration recommendations with modern implementation patterns.
