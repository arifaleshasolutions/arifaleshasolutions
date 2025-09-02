# Inventory Management Module - Fabric Management Sub-module

## Overview
The Fabric Management module handles both Grey Fabric and Finish Fabric inventory operations. It consists of four main components: Grey Fabric Receive, Grey Fabric Issue, Finish Fabric Receive, and Finish Fabric Issue. This system manages the complete fabric lifecycle from knitting production to consumption, including batch management, roll tracking, quality control, and storage location management.

## Grey Fabric Receive Form Structure

### Master Form: `greyreceive_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from grey_fabric_receive.php
var required_fields = "cbo_company_id*cbo_receive_basis*txt_receive_date*txt_receive_chal_no*cbo_store_name*cbo_knitting_source*cbo_knitting_company";
```

#### Complete Grey Fabric Receive Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Received ID** | `txt_recieved_id` | text_boxes | **Yes** | - | readonly | Auto-generated or browse popup |
| **Company** | `cbo_company_id` | dropdown | **Yes** | - | onChange loads buyer/store | Company selection |
| **Receive Basis** | `cbo_receive_basis` | dropdown | **Yes** | - | onChange="active_inactive()" | Receive basis (Booking/Production/etc.) |
| **Receive Date** | `txt_receive_date` | datepicker | **Yes** | - | - | Receive date |
| **Receive Challan No** | `txt_receive_chal_no` | text_boxes | **Yes** | - | - | Challan number |
| **Booking/WO/PI** | `txt_booking_no` | text_boxes | Conditional | - | readonly, onDblClick popup | Booking reference |
| **Booking ID** | `txt_booking_no_id` | text_boxes | Conditional | - | hidden | Booking ID reference |
| **Buyer Name** | `cbo_buyer_name` | dropdown | No | - | disabled | Buyer from booking |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | - | - | Store selection |
| **Knitting Source** | `cbo_knitting_source` | dropdown | **Yes** | - | onChange="load_drop_down()" | Knitting source (In-house/Outbound) |
| **Knitting Company** | `cbo_knitting_company` | dropdown | **Yes** | - | onChange="load_location()" | Knitting company |
| **Location** | `cbo_location_name` | dropdown | No | - | onChange="load_floor()" | Location selection |
| **Yarn Issue Challan No** | `txt_yarn_issue_challan_no` | text_boxes | No | - | readonly, onDblClick popup | Yarn issue reference |
| **Job No** | `txt_job_no` | text_boxes | No | - | readonly | Job number |
| **Remarks** | `txt_remarks` | text_boxes | No | - | - | General remarks |

### Grey Fabric Details Form

#### Fabric Specification Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Body Part** | `cbo_body_part` | dropdown | **Yes** | Body part selection |
| **Fabric Description** | `txt_fabric_description` | text_boxes | **Yes** | Fabric description (readonly, popup) |
| **Fabric Description ID** | `fabric_desc_id` | text_boxes | **Yes** | Hidden fabric description ID |
| **GSM** | `txt_gsm` | text_boxes_numeric | **Yes** | GSM weight |
| **Width** | `txt_width` | text_boxes_numeric | **Yes** | Fabric width |
| **Color** | `cbo_color` | dropdown | No | Color selection |
| **Color Range** | `cbo_color_range` | dropdown | No | Color range |
| **Yarn Lot** | `txt_yarn_lot` | text_boxes | No | Yarn lot number |
| **Yarn Count** | `txt_yarn_count` | text_boxes | No | Yarn count |
| **Brand** | `cbo_brand` | dropdown | No | Brand selection |
| **Stitch Length** | `txt_stitch_length` | text_boxes_numeric | No | Stitch length |

#### Production Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Floor** | `cbo_floor_id` | dropdown | Floor selection |
| **Machine No** | `cbo_machine_name` | dropdown | Machine selection |
| **Shift Name** | `cbo_shift_name` | dropdown | Shift selection |
| **Order No** | `txt_order_no` | text_boxes | Order reference (readonly, popup) |
| **Order ID** | `all_po_id` | text_boxes | Hidden order ID |

#### Quantity Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Grey Receive Qnty** | `txt_receive_qnty` | text_boxes_numeric | **Yes** | Received quantity |
| **Reject Fabric Receive** | `txt_reject_fabric_receive` | text_boxes_numeric | No | Reject quantity |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **No of Roll** | `txt_no_of_roll` | text_boxes_numeric | Conditional | Number of rolls |

#### Storage Location Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Room** | `txt_room` | text_boxes_numeric | Room number |
| **Rack** | `txt_rack` | text_boxes_numeric | Rack number |
| **Shelf** | `txt_self` | text_boxes_numeric | Shelf number |
| **Bin/Box** | `txt_binbox` | text_boxes_numeric | Bin/box number |

## Finish Fabric Receive Form Structure

### Master Form: `finishFabricReceive_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from knit_finish_fabric_receive.php
var required_fields = "cbo_company_id*cbo_receive_basis*txt_receive_date*cbo_store_name*cbo_dyeing_source*cbo_dyeing_company";
```

#### Complete Finish Fabric Receive Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **System ID** | `txt_system_id` | text_boxes | **Yes** | Auto-generated or browse popup |
| **Company** | `cbo_company_id` | dropdown | **Yes** | Company selection |
| **Receive Basis** | `cbo_receive_basis` | dropdown | **Yes** | Receive basis |
| **Receive Date** | `txt_receive_date` | datepicker | **Yes** | Receive date |
| **Challan No** | `txt_challan_no` | text_boxes | No | Challan number |
| **WO/PI/Production** | `txt_booking_no` | text_boxes | Conditional | Booking reference (popup) |
| **Booking ID** | `txt_booking_no_id` | text_boxes | Conditional | Hidden booking ID |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | Store selection |
| **Dyeing Source** | `cbo_dyeing_source` | dropdown | **Yes** | Dyeing source |
| **Dyeing Company** | `cbo_dyeing_company` | dropdown | **Yes** | Dyeing company |
| **Location** | `cbo_location` | dropdown | No | Location selection |
| **Grey Issue Challan No** | `txt_grey_issue_challan_no` | text_boxes | No | Grey issue reference (popup) |
| **Remarks** | `txt_remarks` | text_boxes | No | General remarks |

### Finish Fabric Details Form

#### Fabric Specification Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Body Part** | `cbo_body_part` | dropdown | **Yes** | Body part selection |
| **Fabric Description** | `txt_fabric_desc` | text_boxes | **Yes** | Fabric description (popup) |
| **Fabric Description ID** | `fabric_desc_id` | text_boxes | **Yes** | Hidden fabric description ID |
| **GSM** | `txt_gsm` | text_boxes_numeric | **Yes** | GSM weight |
| **Dia/Width** | `txt_dia_width` | text_boxes_numeric | **Yes** | Dia width |
| **Batch Number** | `txt_batch_no` | text_boxes | **Yes** | Batch number (popup) |
| **Batch ID** | `hidden_batch_id` | text_boxes | **Yes** | Hidden batch ID |
| **Color** | `cbo_color` | dropdown | **Yes** | Color selection |

#### Production Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Production Quantity** | `txt_production_qty` | text_boxes_numeric | Production quantity (readonly) |
| **Reject Quantity** | `txt_reject_qty` | text_boxes_numeric | Reject quantity |
| **UOM** | `cbo_uom` | dropdown | Unit of measurement |
| **No of Roll** | `txt_no_of_roll` | text_boxes_numeric | Number of rolls |

#### Storage Location Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Floor** | `cbo_floor` | dropdown | Floor selection |
| **Room** | `cbo_room` | dropdown | Room selection |
| **Rack** | `cbo_rack` | dropdown | Rack selection |
| **Shelf** | `cbo_shelf` | dropdown | Shelf selection |

## Database Schema

### Primary Table: `inv_receive_master` (Fabric Receive Master)

```sql
CREATE TABLE inv_receive_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recv_number_prefix VARCHAR(100),
    recv_number_prefix_num INT,
    recv_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL, -- 22=Knit Grey, 23=Woven Grey, 37=Knit Finish, 68=Woven Finish
    item_category INT NOT NULL, -- 13=Grey Fabric, 2=Knit Finish, 3=Woven Finish
    company_id INT NOT NULL,
    receive_basis INT NOT NULL,
    receive_date DATE NOT NULL,
    booking_id INT,
    booking_no VARCHAR(100),
    booking_without_order TINYINT DEFAULT 0,
    challan_no VARCHAR(100),
    store_id INT NOT NULL,
    knitting_source INT,
    knitting_company INT,
    location_id INT,
    yarn_issue_challan_no VARCHAR(100),
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    FOREIGN KEY (knitting_company) REFERENCES lib_company(id),
    INDEX idx_recv_number (recv_number),
    INDEX idx_company_date (company_id, receive_date),
    INDEX idx_entry_form (entry_form),
    INDEX idx_item_category (item_category)
);
```

### Secondary Table: `pro_grey_prod_entry_dtls` (Grey Fabric Details)

```sql
CREATE TABLE pro_grey_prod_entry_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    trans_id INT NOT NULL,
    prod_id INT NOT NULL,
    body_part_id INT NOT NULL,
    febric_description_id INT,
    gsm VARCHAR(100),
    width VARCHAR(100),
    no_of_roll INT,
    order_id TEXT,
    grey_receive_qnty DECIMAL(12,4) NOT NULL,
    reject_fabric_receive DECIMAL(12,4),
    uom INT,
    yarn_lot VARCHAR(100),
    yarn_count VARCHAR(100),
    brand_id INT,
    shift_name INT,
    floor_id INT,
    machine_no_id INT,
    room VARCHAR(50),
    rack VARCHAR(50),
    self VARCHAR(50),
    bin_box VARCHAR(50),
    color_id INT,
    color_range_id INT,
    stitch_length DECIMAL(10,2),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES inv_receive_master(id),
    FOREIGN KEY (trans_id) REFERENCES inv_transaction(id),
    FOREIGN KEY (prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (body_part_id) REFERENCES lib_body_part(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_prod_id (prod_id),
    INDEX idx_body_part (body_part_id)
);
```

### Finish Fabric Details Table: `pro_finish_fabric_rcv_dtls`

```sql
CREATE TABLE pro_finish_fabric_rcv_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    trans_id INT NOT NULL,
    prod_id INT NOT NULL,
    batch_id INT NOT NULL,
    body_part_id INT NOT NULL,
    fabric_description_id INT,
    gsm VARCHAR(100),
    width VARCHAR(100),
    dia_width_type INT,
    color_id INT NOT NULL,
    production_qty DECIMAL(12,4),
    reject_qty DECIMAL(12,4),
    no_of_roll INT,
    order_id TEXT,
    buyer_id INT,
    uom INT,
    fabric_shade INT,
    floor INT,
    room VARCHAR(50),
    rack_no VARCHAR(50),
    shelf_no VARCHAR(50),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES inv_receive_master(id),
    FOREIGN KEY (trans_id) REFERENCES inv_transaction(id),
    FOREIGN KEY (prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    FOREIGN KEY (body_part_id) REFERENCES lib_body_part(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_batch_id (batch_id),
    INDEX idx_prod_id (prod_id)
);
```

### Roll Details Table: `pro_roll_details`

```sql
CREATE TABLE pro_roll_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    barcode_no VARCHAR(100) NOT NULL UNIQUE,
    mst_id INT NOT NULL,
    dtls_id INT NOT NULL,
    po_breakdown_id INT,
    entry_form INT NOT NULL,
    qnty DECIMAL(12,4) NOT NULL,
    roll_no INT,
    roll_id INT,
    booking_without_order TINYINT DEFAULT 0,
    booking_no VARCHAR(100),
    is_transfer TINYINT DEFAULT 0,
    transfer_criteria INT,
    is_sales TINYINT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES inv_receive_master(id),
    FOREIGN KEY (dtls_id) REFERENCES pro_grey_prod_entry_dtls(id),
    FOREIGN KEY (po_breakdown_id) REFERENCES wo_po_break_down(id),
    UNIQUE KEY unique_barcode (barcode_no),
    INDEX idx_mst_id (mst_id),
    INDEX idx_dtls_id (dtls_id),
    INDEX idx_entry_form (entry_form)
);
```

### Batch Master Table: `pro_batch_create_mst`

```sql
CREATE TABLE pro_batch_create_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    batch_no VARCHAR(100) NOT NULL,
    entry_form INT NOT NULL,
    batch_date DATE NOT NULL,
    batch_against INT,
    batch_for INT,
    company_id INT NOT NULL,
    working_company_id INT,
    color_id INT NOT NULL,
    batch_weight DECIMAL(12,4),
    total_trims_weight DECIMAL(12,4),
    save_string TEXT,
    color_range_id INT,
    organic VARCHAR(50),
    process_id TEXT,
    dur_req_hr INT,
    dur_req_min INT,
    collar_qty DECIMAL(12,4),
    cuff_qty DECIMAL(12,4),
    dyeing_machine INT,
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    UNIQUE KEY unique_batch_no (batch_no, company_id),
    INDEX idx_batch_date (batch_date),
    INDEX idx_color_id (color_id)
);
```

## Business Logic Examples

### 1. Grey Fabric Receive Validation
```javascript
function fnc_grey_fabric_receive(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    if(form_validation('cbo_company_id*cbo_receive_basis*txt_receive_date*txt_receive_chal_no*cbo_store_name*cbo_knitting_source*cbo_knitting_company','Company*Receive Basis*Receive Date*Challan No*Store Name*Knitting Source*Knitting Company')==false) {
        return;
    }
    
    // Validate fabric details
    if(form_validation('cbo_body_part*txt_fabric_description*txt_gsm*txt_width*txt_receive_qnty*cbo_uom','Body Part*Fabric Description*GSM*Width*Receive Qnty*UOM')==false) {
        return;
    }
    
    // Quantity validation
    var receive_qnty = $('#txt_receive_qnty').val()*1;
    if(receive_qnty <= 0) {
        alert("Receive quantity must be greater than zero");
        return;
    }
    
    // Roll validation for roll maintained
    var roll_maintained = $('#roll_maintained').val();
    if(roll_maintained == 1) {
        var no_of_roll = $('#txt_no_of_roll').val()*1;
        if(no_of_roll <= 0) {
            alert("Number of roll must be greater than zero");
            return;
        }
    }
}
```

### 2. Batch Number Generation
```javascript
function generate_batch_no() {
    var company_id = $('#cbo_company_id').val();
    var color_id = $('#cbo_color').val();
    var batch_date = $('#txt_receive_date').val();
    
    if(company_id != 0 && color_id != 0) {
        var batch_data = return_global_ajax_value(company_id+"**"+color_id+"**"+batch_date, 'generate_batch_no', '', 'requires/knit_finish_fabric_receive_controller');
        $('#txt_batch_no').val(batch_data);
    }
}
```

### 3. Roll Barcode Generation
```javascript
function generate_report_file(data, action) {
    window.open("requires/grey_fabric_receive_controller.php?data=" + data + '&action=' + action, true);
}

function print_barcode() {
    var dtls_id = $('#update_dtls_id').val();
    if(dtls_id == "") {
        alert("Save First");
        return;
    }
    
    var data = "";
    var error = 1;
    $("input[name=chkBundle]").each(function(index, element) {
        if($(this).prop('checked') == true) {
            error = 0;
            var idd = $(this).attr('id').split("_");
            var roll_id = $('#txtRollTableId_' + idd[1]).val();
            if(roll_id != "") {
                if(data == "") data = $('#txtRollTableId_' + idd[1]).val();
                else data = data + "," + $('#txtRollTableId_' + idd[1]).val();
            }
        }
    });
    
    if(error == 1) {
        alert('No data selected');
        return;
    }
    
    data = data + "***" + dtls_id;
    window.open("requires/grey_fabric_receive_controller.php?data=" + data + '&action=report_barcode_generation', true);
}
```

### 4. Fabric Issue Validation
```javascript
function fnc_grey_fabric_issue_roll_wise(operation) {
    if(operation == 2) {
        show_msg('13');
        return;
    }
    
    if(form_validation('cbo_company_id*cbo_dyeing_source*cbo_dyeing_company*txt_issue_date*cbo_issue_purpose','Company*Dyeing Source*Dyeing Company*Issue Date*Issue Purpose') == false) {
        return;
    }
    
    // Check if any roll is selected
    var total_row = $('#scanning_tbl tbody tr').length;
    if(total_row < 1) {
        alert("Please scan at least one barcode");
        return;
    }
    
    // Validate issue quantity
    var total_issue_qnty = 0;
    $("#scanning_tbl").find('tbody tr').each(function() {
        var issue_qnty = $(this).find('input[name="issueqnty[]"]').val() * 1;
        total_issue_qnty += issue_qnty;
    });
    
    if(total_issue_qnty <= 0) {
        alert("Issue quantity must be greater than zero");
        return;
    }
}
```

### 5. Storage Location Loading
```javascript
function load_location() {
    var cbo_company_id = $('#cbo_company_id').val();
    var cbo_knitting_source = $('#cbo_knitting_source').val();
    var cbo_knitting_company = $('#cbo_knitting_company').val();
    
    if(cbo_knitting_source == 1) {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_knitting_company, 'load_drop_down_location', 'location_td');
    } else {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_company_id, 'load_drop_down_location', 'location_td');
    }
}

function load_floor() {
    var cbo_company_id = $('#cbo_company_id').val();
    var cbo_knitting_source = $('#cbo_knitting_source').val();
    var cbo_knitting_company = $('#cbo_knitting_company').val();
    var cbo_location_name = $('#cbo_location_name').val();
    
    if(cbo_knitting_source == 1) {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_knitting_company + '_' + cbo_location_name, 'load_drop_down_floor', 'floor_td');
    } else {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_company_id + '_' + cbo_location_name, 'load_drop_down_floor', 'floor_td');
    }
}

function load_machine() {
    var cbo_company_id = $('#cbo_company_id').val();
    var cbo_knitting_source = $('#cbo_knitting_source').val();
    var cbo_knitting_company = $('#cbo_knitting_company').val();
    var cbo_floor_id = $('#cbo_floor_id').val();
    
    if(cbo_knitting_source == 1) {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_knitting_company + '_' + cbo_floor_id, 'load_drop_machine', 'machine_td');
    } else {
        load_drop_down('requires/grey_fabric_receive_controller', cbo_company_id + '_' + cbo_floor_id, 'load_drop_machine', 'machine_td');
    }
}
```

## Dropdown Options

### Receive Basis Options
```php
$receive_basis_arr = array(1=>"Booking",2=>"Independent",4=>"Sales Order",9=>"Production");
```

### Knitting Source Options
```php
$knitting_source = array(1=>"In-house",3=>"Out-bound Subcontracting");
```

### Body Part Options
```php
// From lib_body_part table
$body_part = array(1=>"Main Fabric",2=>"Collar",3=>"Cuff",4=>"Hood",5=>"Pocket");
```

### UOM Options
```php
$unit_of_measurement = array(12=>"Kg",23=>"Mtr",27=>"Yds");
```

### Color Range Options
```php
$color_range = array(1=>"Dark Color",2=>"Light Color",3=>"Black Color",4=>"White Color");
```

### Shift Options
```php
$shift_name = array(1=>"A",2=>"B",3=>"C");
```

### Issue Purpose Options
```php
$yarn_issue_purpose = array(1=>"Knitting",2=>"Yarn Dyeing",4=>"Sample",8=>"Dyeing",9=>"Cutting",15=>"Fabric Dyeing");
```

## Sample Data Examples

### Typical Grey Fabric Receive Entry
```
Received ID: GFR-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Receive Basis: Production
Receive Date: 2024-01-20
Receive Challan No: KNT-CH-001
Booking/WO/PI: FB-24-001
Buyer Name: H&M
Store Name: Grey Fabric Store
Knitting Source: In-house
Knitting Company: ABC Garments Ltd.
Location: Factory-1
Yarn Issue Challan No: YIS-24-001
Job No: HM-JOB-001

Fabric Details:
Body Part: Main Fabric
Fabric Description: 100% Cotton Single Jersey
GSM: 180
Width: 72"
Color: Raw White
Color Range: White Color
Yarn Lot: LOT-2024-001
Yarn Count: 30s
Brand: Premium Cotton
Stitch Length: 2.8mm

Production Details:
Floor: 2nd Floor
Machine No: KNT-001
Shift Name: A
Order No: HM-PO-2024-001

Quantities:
Grey Receive Qnty: 500 KG
Reject Fabric Receive: 5 KG
UOM: KG
No of Roll: 25

Storage Location:
Room: 201
Rack: A-01
Shelf: 01
Bin/Box: 001
```

### Typical Finish Fabric Receive Entry
```
System ID: FFR-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Receive Basis: Production
Receive Date: 2024-01-25
Challan No: DYE-CH-001
WO/PI/Production: BATCH-24-001
Store Name: Finish Fabric Store
Dyeing Source: In-house
Dyeing Company: ABC Garments Ltd.
Location: Factory-1
Grey Issue Challan No: GIS-24-001

Fabric Details:
Body Part: Main Fabric
Fabric Description: 100% Cotton Single Jersey
GSM: 180
Dia/Width: 72"
Batch Number: BATCH-24-001
Color: Navy Blue

Production Details:
Production Quantity: 480 KG
Reject Quantity: 3 KG
UOM: KG
No of Roll: 24

Storage Location:
Floor: 3rd Floor
Room: 301
Rack: B-01
Shelf: 02
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/GreyFabricReceive.php
class GreyFabricReceive extends Model
{
    protected $table = 'inv_receive_master';

    protected $fillable = [
        'recv_number', 'company_id', 'receive_basis', 'receive_date',
        'booking_id', 'booking_no', 'booking_without_order', 'challan_no',
        'store_id', 'knitting_source', 'knitting_company', 'location_id',
        'yarn_issue_challan_no', 'remarks'
    ];

    protected $casts = [
        'receive_date' => 'date',
        'booking_without_order' => 'boolean',
    ];

    // Scope for grey fabric receives
    public function scopeGreyFabric($query) {
        return $query->whereIn('item_category', [13])
                    ->whereIn('entry_form', [22, 23]); // 22=Knit Grey, 23=Woven Grey
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function knittingCompany() {
        return $this->belongsTo(Company::class, 'knitting_company');
    }

    public function greyDetails() {
        return $this->hasMany(GreyFabricDetail::class, 'mst_id');
    }

    public function rollDetails() {
        return $this->hasMany(RollDetail::class, 'mst_id');
    }

    // Auto-generate receive number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->recv_number)) {
                $model->recv_number = static::generateReceiveNumber($model->company_id, $model->entry_form);
                $model->item_category = 13; // Grey Fabric
            }
        });
    }

    public static function generateReceiveNumber($companyId, $entryForm) {
        $prefix = $entryForm == 22 ? 'KGF-' : 'WGF-'; // Knit/Woven Grey Fabric
        $prefix .= date('y');

        $lastReceive = static::where('company_id', $companyId)
            ->where('entry_form', $entryForm)
            ->whereYear('created_at', date('Y'))
            ->orderBy('recv_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastReceive ? $lastReceive->recv_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/GreyFabricDetail.php
class GreyFabricDetail extends Model
{
    protected $table = 'pro_grey_prod_entry_dtls';

    protected $fillable = [
        'mst_id', 'trans_id', 'prod_id', 'body_part_id', 'febric_description_id',
        'gsm', 'width', 'no_of_roll', 'order_id', 'grey_receive_qnty',
        'reject_fabric_receive', 'uom', 'yarn_lot', 'yarn_count', 'brand_id',
        'shift_name', 'floor_id', 'machine_no_id', 'room', 'rack', 'self',
        'bin_box', 'color_id', 'color_range_id', 'stitch_length'
    ];

    protected $casts = [
        'grey_receive_qnty' => 'decimal:4',
        'reject_fabric_receive' => 'decimal:4',
        'stitch_length' => 'decimal:2',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(GreyFabricReceive::class, 'mst_id');
    }

    public function transaction() {
        return $this->belongsTo(InventoryTransaction::class, 'trans_id');
    }

    public function product() {
        return $this->belongsTo(FabricProduct::class, 'prod_id');
    }

    public function bodyPart() {
        return $this->belongsTo(BodyPart::class, 'body_part_id');
    }

    public function fabricDescription() {
        return $this->belongsTo(FabricDescription::class, 'febric_description_id');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function rollDetails() {
        return $this->hasMany(RollDetail::class, 'dtls_id');
    }
}

// app/Models/FinishFabricReceive.php
class FinishFabricReceive extends Model
{
    protected $table = 'inv_receive_master';

    protected $fillable = [
        'recv_number', 'company_id', 'receive_basis', 'receive_date',
        'booking_id', 'booking_no', 'challan_no', 'store_id',
        'knitting_source', 'knitting_company', 'location_id', 'remarks'
    ];

    protected $casts = [
        'receive_date' => 'date',
    ];

    // Scope for finish fabric receives
    public function scopeFinishFabric($query) {
        return $query->whereIn('item_category', [2, 3])
                    ->whereIn('entry_form', [37, 68]); // 37=Knit Finish, 68=Woven Finish
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function finishDetails() {
        return $this->hasMany(FinishFabricDetail::class, 'mst_id');
    }

    // Auto-generate receive number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->recv_number)) {
                $model->recv_number = static::generateReceiveNumber($model->company_id, $model->entry_form);
            }
        });
    }
}

// app/Models/FinishFabricDetail.php
class FinishFabricDetail extends Model
{
    protected $table = 'pro_finish_fabric_rcv_dtls';

    protected $fillable = [
        'mst_id', 'trans_id', 'prod_id', 'batch_id', 'body_part_id',
        'fabric_description_id', 'gsm', 'width', 'dia_width_type',
        'color_id', 'production_qty', 'reject_qty', 'no_of_roll',
        'order_id', 'buyer_id', 'uom', 'fabric_shade',
        'floor', 'room', 'rack_no', 'shelf_no'
    ];

    protected $casts = [
        'production_qty' => 'decimal:4',
        'reject_qty' => 'decimal:4',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(FinishFabricReceive::class, 'mst_id');
    }

    public function batch() {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function product() {
        return $this->belongsTo(FabricProduct::class, 'prod_id');
    }

    public function bodyPart() {
        return $this->belongsTo(BodyPart::class, 'body_part_id');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }
}

// app/Models/RollDetail.php
class RollDetail extends Model
{
    protected $table = 'pro_roll_details';

    protected $fillable = [
        'barcode_no', 'mst_id', 'dtls_id', 'po_breakdown_id', 'entry_form',
        'qnty', 'roll_no', 'roll_id', 'booking_without_order', 'booking_no',
        'is_transfer', 'transfer_criteria', 'is_sales'
    ];

    protected $casts = [
        'qnty' => 'decimal:4',
        'booking_without_order' => 'boolean',
        'is_transfer' => 'boolean',
        'is_sales' => 'boolean',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(GreyFabricReceive::class, 'mst_id');
    }

    public function detail() {
        return $this->belongsTo(GreyFabricDetail::class, 'dtls_id');
    }

    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_breakdown_id');
    }

    // Generate unique barcode
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->barcode_no)) {
                $model->barcode_no = static::generateBarcode();
            }
        });
    }

    public static function generateBarcode() {
        do {
            $barcode = date('y') . str_pad(mt_rand(1, 99999999), 8, '0', STR_PAD_LEFT);
        } while (static::where('barcode_no', $barcode)->exists());

        return $barcode;
    }
}

// app/Models/Batch.php
class Batch extends Model
{
    protected $table = 'pro_batch_create_mst';

    protected $fillable = [
        'batch_no', 'entry_form', 'batch_date', 'batch_against', 'batch_for',
        'company_id', 'working_company_id', 'color_id', 'batch_weight',
        'total_trims_weight', 'save_string', 'color_range_id', 'organic',
        'process_id', 'dur_req_hr', 'dur_req_min', 'collar_qty', 'cuff_qty',
        'dyeing_machine', 'remarks'
    ];

    protected $casts = [
        'batch_date' => 'date',
        'batch_weight' => 'decimal:4',
        'total_trims_weight' => 'decimal:4',
        'collar_qty' => 'decimal:4',
        'cuff_qty' => 'decimal:4',
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function finishFabricDetails() {
        return $this->hasMany(FinishFabricDetail::class, 'batch_id');
    }

    // Auto-generate batch number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->batch_no)) {
                $model->batch_no = static::generateBatchNumber($model->company_id);
            }
        });
    }

    public static function generateBatchNumber($companyId) {
        $prefix = 'BATCH-' . date('y');

        $lastBatch = static::where('company_id', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = $lastBatch ? (intval(substr($lastBatch->batch_no, -4)) + 1) : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
```

This completes the comprehensive Fabric Management documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for both grey and finish fabric management.
