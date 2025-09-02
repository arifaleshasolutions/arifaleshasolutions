# Production Management Module - Production Planning Sub-module

## Overview
The Production Planning module manages the complete production planning workflow from capacity planning to line allocation. It consists of four main components: Planning Board, Cutting Plan, Line Planning, and Capacity Planning. This system handles production scheduling, resource allocation, efficiency calculations, and timeline management for garment manufacturing operations.

## Planning Board Form Structure

### Master Form: `planning_board_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from planning_board.php
var required_fields = "cbo_company_mst*cbo_location_name*txt_start_date";
```

#### Complete Planning Board Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Company Name** | `cbo_company_mst` | dropdown | **Yes** | - | onChange loads location | Company selection |
| **Location Name** | `cbo_location_name` | dropdown | **Yes** | - | - | Location selection |
| **Plan Start Date** | `txt_start_date` | datepicker | **Yes** | - | readonly | Planning start date |
| **Search Text** | `txt_search_text` | text_boxes | No | - | onDblClick="search_element()" | Search functionality |
| **Current Date** | `txt_cdate` | text_boxes | No | - | hidden | Current date reference |

### Line Planning Details Form

#### Line Selection Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Line Selection** | `cbo_line_selection` | dropdown | **Yes** | Production line selection |
| **Line Date** | `txt_line_date` | datepicker | **Yes** | Line planning date |
| **Plan Quantity** | `txt_plan_qnty` | text_boxes_numeric | **Yes** | Planned quantity |

#### Planning Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Complexity Selection** | `cbo_complexity_selection` | dropdown | Complexity level |
| **First Day Output** | `txt_first_day` | text_boxes_numeric | First day production target |
| **Increment** | `txt_increment` | text_boxes_numeric | Daily increment |
| **Target** | `txt_target` | text_boxes_numeric | Daily target |

## Cutting Plan Form Structure

### Master Form: `cut_and_lay_entry_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from cut_and_lay_entry.php line 279
form_validation('cbo_company_name*txt_job_no*txt_entry_date*txt_end_date','Company Name*Job No*Plan Start Date*Plan End Date')
```

#### Complete Cutting Plan Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Update ID** | `update_id` | text_boxes | **Yes** | - | hidden | Update reference ID |
| **Update Table ID** | `update_tbl_id` | text_boxes | **Yes** | - | hidden | Update table reference |
| **Job Number** | `txt_job_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Job number selection |
| **Batch Number** | `txt_batch_no` | text_boxes | No | - | readonly, onDblClick popup | Batch number |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads floor/location | Company selection |
| **Floor Name** | `cbo_floor_name` | dropdown | No | - | - | Floor selection |
| **Location Name** | `cbo_location_name` | dropdown | No | - | - | Location selection |
| **Cutting Number** | `txt_cutting_no` | text_boxes | **Yes** | - | readonly | Auto-generated cutting number |
| **Table Number** | `txt_table_no` | text_boxes | No | - | - | Cutting table number |
| **Entry Date** | `txt_entry_date` | datepicker | **Yes** | - | - | Plan start date |
| **End Date** | `txt_end_date` | datepicker | **Yes** | - | - | Plan end date |
| **Marker Length** | `txt_marker_length` | text_boxes_numeric | No | - | - | Marker length |
| **Marker Width** | `txt_marker_width` | text_boxes_numeric | No | - | - | Marker width |
| **Fabric Width** | `txt_fabric_width` | text_boxes_numeric | No | - | - | Fabric width |
| **GSM** | `txt_gsm` | text_boxes_numeric | No | - | - | GSM weight |
| **In Time Hours** | `txt_in_time_hours` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | In time hours |
| **In Time Minutes** | `txt_in_time_minuties` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | In time minutes |
| **Out Time Hours** | `txt_out_time_hours` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | Out time hours |
| **Out Time Minutes** | `txt_out_time_minuties` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | Out time minutes |
| **Width/Dia** | `cbo_width_dia` | dropdown | No | - | - | Width/Dia type |
| **Lay Weight** | `txt_lay_wght` | text_boxes_numeric | No | - | - | Lay weight |
| **Marker Consumption** | `txt_marker_cons` | text_boxes_numeric | No | - | - | Marker consumption |

### Cutting Details Form (Dynamic Table)

#### Order Details Fields

| Field Name | HTML ID Pattern | Type | Required | Description |
|------------|-----------------|------|----------|-------------|
| **Order Number** | `cboorderno_{i}` | dropdown | **Yes** | Order selection |
| **New Order** | `neworder_{i}` | text_boxes | No | Hidden new order reference |
| **Order Cut Number** | `orderCutNo_{i}` | text_boxes_numeric | **Yes** | Order cut number |
| **Ship Date** | `txtshipdate_{i}` | datepicker | No | Shipment date (readonly) |
| **Color** | `cbocolor_{i}` | dropdown | **Yes** | Color selection |
| **Plies** | `txtplics_{i}` | text_boxes_numeric | **Yes** | Number of plies |
| **Size Ratio** | `txtsizeRatio_{i}` | text_boxes | No | Size ratio |
| **Marker Quantity** | `txtmarkerqty_{i}` | text_boxes_numeric | No | Marker quantity |
| **Order Quantity** | `txtorderqty_{i}` | text_boxes_numeric | No | Order quantity (readonly) |
| **Total Lay Quantity** | `txttotallay_{i}` | text_boxes_numeric | No | Total lay quantity |
| **Lay Balance Quantity** | `txtlaybalanceqty_{i}` | text_boxes_numeric | No | Lay balance quantity |

## Database Schema

### Primary Table: `ppl_planning_info_entry_mst` (Planning Master)

```sql
CREATE TABLE ppl_planning_info_entry_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_id INT NOT NULL,
    buyer_id INT NOT NULL,
    booking_no VARCHAR(100) NOT NULL,
    body_part_id INT NOT NULL,
    color_type_id INT NOT NULL,
    determination_id INT NOT NULL,
    fabric_desc VARCHAR(500),
    gsm_weight VARCHAR(100),
    dia VARCHAR(100),
    width_dia_type INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (buyer_id) REFERENCES lib_buyer(id),
    FOREIGN KEY (body_part_id) REFERENCES lib_body_part(id),
    INDEX idx_booking_no (booking_no),
    INDEX idx_company_buyer (company_id, buyer_id)
);
```

### Secondary Table: `ppl_planning_info_entry_dtls` (Planning Details)

```sql
CREATE TABLE ppl_planning_info_entry_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    knitting_source INT NOT NULL,
    knitting_party INT NOT NULL,
    color_id INT,
    color_range INT,
    machine_dia VARCHAR(100),
    width_dia_type INT,
    machine_gg VARCHAR(100),
    fabric_dia VARCHAR(100),
    program_qnty DECIMAL(12,4) NOT NULL,
    stitch_length DECIMAL(10,2),
    spandex_stitch_length DECIMAL(10,2),
    draft_ratio DECIMAL(10,2),
    machine_id INT,
    machine_capacity DECIMAL(12,4),
    distribution_qnty DECIMAL(12,4),
    status INT DEFAULT 1,
    start_date DATE,
    end_date DATE,
    program_date DATE,
    feeder VARCHAR(100),
    remarks VARCHAR(500),
    save_data TEXT,
    no_fo_feeder_data TEXT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES ppl_planning_info_entry_mst(id),
    FOREIGN KEY (knitting_party) REFERENCES lib_company(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    FOREIGN KEY (machine_id) REFERENCES lib_machine_name(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_program_date (program_date),
    INDEX idx_knitting_party (knitting_party)
);
```

### Sewing Plan Board Table: `ppl_sewing_plan_board`

```sql
CREATE TABLE ppl_sewing_plan_board (
    id INT PRIMARY KEY AUTO_INCREMENT,
    line_id INT NOT NULL,
    po_break_down_id INT NOT NULL,
    plan_id VARCHAR(100),
    start_date DATE NOT NULL,
    start_hour INT,
    end_date DATE NOT NULL,
    end_hour INT,
    duration INT,
    plan_qnty DECIMAL(12,4) NOT NULL,
    comp_level INT,
    first_day_output DECIMAL(12,4),
    increment_qty DECIMAL(12,4),
    terget DECIMAL(12,4),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (line_id) REFERENCES lib_sewing_line(id),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    INDEX idx_line_date (line_id, start_date),
    INDEX idx_po_breakdown (po_break_down_id),
    INDEX idx_plan_date_range (start_date, end_date)
);
```

### Cutting Plan Master Table: `ppl_cut_lay_mst`

```sql
CREATE TABLE ppl_cut_lay_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cutting_no_prefix VARCHAR(100),
    cutting_no_prefix_num INT,
    cutting_no VARCHAR(100) NOT NULL UNIQUE,
    table_no VARCHAR(100),
    job_no VARCHAR(100) NOT NULL,
    batch_id INT,
    company_id INT NOT NULL,
    entry_date DATE NOT NULL,
    start_time TIME,
    end_date DATE NOT NULL,
    end_time TIME,
    marker_length DECIMAL(10,2),
    marker_width DECIMAL(10,2),
    fabric_width DECIMAL(10,2),
    gsm DECIMAL(10,2),
    width_dia INT,
    cad_marker_cons DECIMAL(12,4),
    marker_cons DECIMAL(12,4),
    lay_weight DECIMAL(12,4),
    location_id INT,
    floor_id INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    FOREIGN KEY (location_id) REFERENCES lib_location(id),
    FOREIGN KEY (floor_id) REFERENCES lib_prod_floor(id),
    UNIQUE KEY unique_cutting_no (cutting_no),
    INDEX idx_job_no (job_no),
    INDEX idx_company_date (company_id, entry_date)
);
```

### Cutting Plan Details Table: `ppl_cut_lay_dtls`

```sql
CREATE TABLE ppl_cut_lay_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    order_id INT NOT NULL,
    ship_date DATE,
    color_id INT NOT NULL,
    gmt_item_id INT,
    plies INT NOT NULL,
    marker_qty DECIMAL(12,4),
    order_qty DECIMAL(12,4),
    total_lay_qty DECIMAL(12,4),
    lay_balance_qty DECIMAL(12,4),
    size_qty TEXT,
    size_ratio VARCHAR(500),
    order_cut_no VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES ppl_cut_lay_mst(id),
    FOREIGN KEY (order_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    FOREIGN KEY (gmt_item_id) REFERENCES lib_garments_item(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_order_id (order_id),
    INDEX idx_color_id (color_id)
);
```

### Cutting Plan Size Details Table: `ppl_cut_lay_size_dtls`

```sql
CREATE TABLE ppl_cut_lay_size_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    dtls_id INT NOT NULL,
    color_id INT NOT NULL,
    size_id INT NOT NULL,
    size_qty DECIMAL(12,4),
    marker_qty DECIMAL(12,4),
    bundle_sequence INT,
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES ppl_cut_lay_mst(id),
    FOREIGN KEY (dtls_id) REFERENCES ppl_cut_lay_dtls(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    FOREIGN KEY (size_id) REFERENCES lib_size(id),
    INDEX idx_mst_dtls (mst_id, dtls_id),
    INDEX idx_color_size (color_id, size_id)
);
```

## Business Logic Examples

### 1. Planning Board Validation
```javascript
function fnc_save_planning() {
    var total_plan = 0;
    var poid = "";
    var cmpid = "";
    var cmpstart = "";
    var cmpinc = "";
    var cmptarg = "";
    var lineid = "";
    var startdate = "";
    var duratin = "";
    var planqty = "";
    var enddate = "";
    var planid = "";
    var updid = "";
    var isnew = "";
    var isedited = "";
    
    // Collect planning data from the board
    $(".plan_board_strip").each(function(index, element) {
        var plan_data = $(this).attr('id').split("_");
        if(plan_data[0] == "plan") {
            total_plan++;
            
            if(poid == "") poid = plan_data[1];
            else poid = poid + "**" + plan_data[1];
            
            if(cmpid == "") cmpid = plan_data[2];
            else cmpid = cmpid + "**" + plan_data[2];
            
            // Continue collecting other parameters...
        }
    });
    
    if(total_plan == 0) {
        alert("No plan found to save");
        return;
    }
    
    var operation = 0;
    var data = "action=save_update_delete&operation=" + operation + 
               "&num_row=" + total_plan + 
               "&poid=" + poid + 
               "&cmpid=" + cmpid + 
               "&lineid=" + lineid + 
               "&startdate=" + startdate + 
               "&duratin=" + duratin + 
               "&planqty=" + planqty + 
               "&enddate=" + enddate;
    
    http.open("POST", "requires/planning_board_controller.php", true);
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    http.send(data);
    http.onreadystatechange = fnc_save_planning_response;
}
```

### 2. Cutting Plan Validation
```javascript
function fnc_cut_lay_info(operation) {
    if(form_validation('cbo_company_name*txt_job_no*txt_entry_date*txt_end_date','Company Name*Job No*Plan Start Date*Plan End Date') == false) {
        return;
    }
    
    var row_num = $('#tbl_order_details tbody tr').length;
    var tna_order_id = "";
    
    for(var r = 1; r <= row_num; r++) {
        if(tna_order_id == "") tna_order_id = $("#cboorderno_" + r).val();
        else tna_order_id = tna_order_id + "," + $("#cboorderno_" + r).val();
    }
    
    var cut_start_date = $("#txt_entry_date").val();
    var cut_finish_date = $("#txt_end_date").val();
    var company_name = $("#cbo_company_name").val();
    var tna_data = cut_start_date + "**" + cut_finish_date + "**" + tna_order_id + "**" + company_name;
    
    // Validate order details
    for(var i = 1; i <= row_num; i++) {
        if(form_validation('cboorderno_' + i + '*orderCutNo_' + i + '*cbocolor_' + i + '*txtplics_' + i, 'Order No*Order Cut No*Color*Plies') == false) {
            return;
        }
    }
    
    var data1 = "action=save_update_delete&operation=" + operation + "&row_num=" + row_num + 
                get_submitted_data_string('update_id*update_tbl_id*txt_job_no*txt_batch_no*cbo_company_name*cbo_floor_name*cbo_location_name*txt_cutting_no*txt_table_no*txt_entry_date*txt_marker_length*txt_marker_width*txt_fabric_width*txt_gsm*txt_cutting_no*txt_in_time_hours*txt_in_time_minuties*txt_out_time_hours*txt_out_time_minuties*txt_end_date*cbo_width_dia*txt_lay_wght*txt_marker_cons', "../../");
    
    var data2 = '';
    for(var i = 1; i <= row_num; i++) {
        data2 += get_submitted_data_string('cboorderno_' + i + '*orderCutNo_' + i + '*cbocolor_' + i + '*txtplics_' + i + '*txtsizeRatio_' + i + '*txtmarkerqty_' + i + '*txtorderqty_' + i + '*txttotallay_' + i + '*txtlaybalanceqty_' + i, "../../");
    }
    
    var data = data1 + data2;
    
    http.open("POST", "requires/cut_and_lay_entry_controller.php", true);
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    http.send(data);
    http.onreadystatechange = fnc_cut_lay_info_reponse;
}
```

### 3. Capacity Calculation
```javascript
function calculate_total_qnty(field_name, total_field) {
    var total = 0;
    var row_num = $('#tbl_machine_list tbody tr').length;

    for(var i = 1; i <= row_num; i++) {
        var capacity = $('#' + field_name + i).val() * 1;
        total += capacity;
    }

    $('#' + total_field).val(total);
}

function calculate_noOfDays(i) {
    var distribution_qnty = $('#txt_distribution_qnty_' + i).val() * 1;
    var capacity = $('#txt_capacity_' + i).val() * 1;

    if(capacity > 0) {
        var no_of_days = Math.ceil(distribution_qnty / capacity);
        $('#txt_no_of_days_' + i).val(no_of_days);

        // Calculate end date
        var start_date = $('#txt_start_date_' + i).val();
        if(start_date != "") {
            var end_date = add_days(start_date, no_of_days - 1);
            $('#txt_end_date_' + i).val(end_date);
        }
    }
}
```

### 4. Time Validation
```javascript
function fnc_move_cursor(val, id, field_id, lnth, max_val) {
    var str_length = val.length;

    if(str_length == lnth) {
        $('#' + field_id).select();
        $('#' + field_id).focus();
    }

    if(val > max_val) {
        document.getElementById(id).value = max_val;
    }
}

function fnc_intime_populate(val2, val1) {
    var tot_row = $('#emp_tab tr').length;
    var intimeho = document.getElementById(val1).value;

    if(val2 == '') {
        val2 = '00';
    }

    for(var i = 1; i <= tot_row; i++) {
        if($("#txtintimehours_" + i).val() == '') {
            $("#txtintimehours_" + i).val(intimeho);
            $("#txtintimeminuties_" + i).val(val2);
        }
    }
}

function fnc_outtime_populate(val2, val1) {
    var tot_row = $('#emp_tab tr').length;
    var outtimeho = document.getElementById(val1).value;

    if(val2 == '') {
        val2 = '00';
    }

    for(var i = 1; i <= tot_row; i++) {
        if($("#txtouttimehours_" + i).val() == '') {
            $("#txtouttimehours_" + i).val(outtimeho);
            $("#txtouttimeminuties_" + i).val(val2);
        }
    }
}
```

### 5. Line Efficiency Calculation
```javascript
function calculate_line_efficiency(line_id, target_qty, actual_qty, working_hours) {
    var standard_minutes = target_qty * $('#smv_' + line_id).val();
    var available_minutes = working_hours * 60;
    var earned_minutes = actual_qty * $('#smv_' + line_id).val();

    var efficiency = (earned_minutes / available_minutes) * 100;

    $('#efficiency_' + line_id).val(efficiency.toFixed(2));

    return efficiency;
}

function calculate_production_target(line_id, smv, working_hours, efficiency) {
    var available_minutes = working_hours * 60;
    var target_minutes = (available_minutes * efficiency) / 100;
    var target_qty = target_minutes / smv;

    $('#target_qty_' + line_id).val(Math.floor(target_qty));

    return Math.floor(target_qty);
}
```

## Dropdown Options

### Knitting Source Options
```php
$knitting_source = array(1=>"In-house",3=>"Out-bound Subcontracting");
```

### Color Range Options
```php
$color_range = array(1=>"Dark Color",2=>"Light Color",3=>"Black Color",4=>"White Color",5=>"Average Color");
```

### Width/Dia Type Options
```php
$fabric_typee = array(1=>"Open Width",2=>"Tubular",3=>"Needle Open");
```

### Feeder Options
```php
$feeder_arr = array(1=>"Full Feeder",2=>"Half Feeder");
```

### Knitting Status Options
```php
$knitting_program_status = array(1=>"Active",2=>"Inactive",3=>"Complete");
```

### Complexity Level Options
```php
$complexity_level = array(1=>"Basic",2=>"Fancy",3=>"Critical",4=>"Average");
```

## Sample Data Examples

### Typical Planning Board Entry
```
Company Name: ABC Garments Ltd.
Location Name: Factory-1
Plan Start Date: 2024-01-20

Line Planning:
Line No: Line-001
Start Date: 2024-01-20
Quantity: 1000 pcs
Complexity: Basic
First Day Output: 200 pcs
Increment: 50 pcs
Target: 500 pcs

Planning Details:
Job No: HM-JOB-001
PO Number: HM-PO-2024-001
Style: ST-001
Plan Cut: 5000 pcs
Shipment Date: 2024-03-15
Duration: 10 days
```

### Typical Cutting Plan Entry
```
Job Number: HM-JOB-001
Batch Number: BATCH-24-001
Company Name: ABC Garments Ltd.
Floor Name: Cutting Floor
Location Name: Factory-1
Cutting Number: CUT-24-001 (Auto-generated)
Table Number: T-001
Entry Date: 2024-01-20
End Date: 2024-01-22
Marker Length: 5.5 meters
Marker Width: 1.8 meters
Fabric Width: 60 inches
GSM: 180
In Time: 08:00 AM
Out Time: 06:00 PM
Width/Dia: Open Width
Lay Weight: 250 KG
Marker Consumption: 2.5 meters

Cutting Details:
1. Order No: HM-PO-2024-001
   Order Cut No: 001
   Ship Date: 2024-03-15
   Color: Navy Blue
   Plies: 50
   Size Ratio: S:M:L:XL = 1:2:2:1
   Marker Qty: 300 pcs
   Order Qty: 1500 pcs
   Total Lay Qty: 300 pcs
   Lay Balance Qty: 1200 pcs

2. Order No: HM-PO-2024-002
   Order Cut No: 001
   Ship Date: 2024-03-20
   Color: Black
   Plies: 40
   Size Ratio: S:M:L:XL = 1:3:3:1
   Marker Qty: 240 pcs
   Order Qty: 1200 pcs
   Total Lay Qty: 240 pcs
   Lay Balance Qty: 960 pcs
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/ProductionPlan.php
class ProductionPlan extends Model
{
    protected $table = 'ppl_planning_info_entry_mst';

    protected $fillable = [
        'company_id', 'buyer_id', 'booking_no', 'body_part_id',
        'color_type_id', 'determination_id', 'fabric_desc',
        'gsm_weight', 'dia', 'width_dia_type'
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function buyer() {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }

    public function bodyPart() {
        return $this->belongsTo(BodyPart::class, 'body_part_id');
    }

    public function planningDetails() {
        return $this->hasMany(ProductionPlanDetail::class, 'mst_id');
    }
}

// app/Models/ProductionPlanDetail.php
class ProductionPlanDetail extends Model
{
    protected $table = 'ppl_planning_info_entry_dtls';

    protected $fillable = [
        'mst_id', 'knitting_source', 'knitting_party', 'color_id',
        'color_range', 'machine_dia', 'width_dia_type', 'machine_gg',
        'fabric_dia', 'program_qnty', 'stitch_length', 'spandex_stitch_length',
        'draft_ratio', 'machine_id', 'machine_capacity', 'distribution_qnty',
        'status', 'start_date', 'end_date', 'program_date', 'feeder', 'remarks'
    ];

    protected $casts = [
        'program_qnty' => 'decimal:4',
        'stitch_length' => 'decimal:2',
        'spandex_stitch_length' => 'decimal:2',
        'draft_ratio' => 'decimal:2',
        'machine_capacity' => 'decimal:4',
        'distribution_qnty' => 'decimal:4',
        'start_date' => 'date',
        'end_date' => 'date',
        'program_date' => 'date',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(ProductionPlan::class, 'mst_id');
    }

    public function knittingParty() {
        return $this->belongsTo(Company::class, 'knitting_party');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function machine() {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

    // Calculate number of days required
    public function calculateDays() {
        if ($this->machine_capacity > 0) {
            return ceil($this->distribution_qnty / $this->machine_capacity);
        }
        return 0;
    }
}

// app/Models/SewingPlanBoard.php
class SewingPlanBoard extends Model
{
    protected $table = 'ppl_sewing_plan_board';

    protected $fillable = [
        'line_id', 'po_break_down_id', 'plan_id', 'start_date', 'start_hour',
        'end_date', 'end_hour', 'duration', 'plan_qnty', 'comp_level',
        'first_day_output', 'increment_qty', 'terget'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'plan_qnty' => 'decimal:4',
        'first_day_output' => 'decimal:4',
        'increment_qty' => 'decimal:4',
        'terget' => 'decimal:4',
    ];

    // Relationships
    public function sewingLine() {
        return $this->belongsTo(SewingLine::class, 'line_id');
    }

    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }

    // Calculate efficiency
    public function calculateEfficiency($actualOutput, $workingHours, $smv) {
        $availableMinutes = $workingHours * 60;
        $earnedMinutes = $actualOutput * $smv;

        if ($availableMinutes > 0) {
            return ($earnedMinutes / $availableMinutes) * 100;
        }

        return 0;
    }

    // Check if plan overlaps with existing plans
    public function hasOverlap($lineId, $startDate, $endDate, $excludeId = null) {
        $query = static::where('line_id', $lineId)
            ->where(function($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function($q2) use ($startDate, $endDate) {
                      $q2->where('start_date', '<', $startDate)
                         ->where('end_date', '>', $endDate);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}

// app/Models/CuttingPlan.php
class CuttingPlan extends Model
{
    protected $table = 'ppl_cut_lay_mst';

    protected $fillable = [
        'cutting_no', 'table_no', 'job_no', 'batch_id', 'company_id',
        'entry_date', 'start_time', 'end_date', 'end_time', 'marker_length',
        'marker_width', 'fabric_width', 'gsm', 'width_dia', 'cad_marker_cons',
        'marker_cons', 'lay_weight', 'location_id', 'floor_id'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'marker_length' => 'decimal:2',
        'marker_width' => 'decimal:2',
        'fabric_width' => 'decimal:2',
        'gsm' => 'decimal:2',
        'cad_marker_cons' => 'decimal:4',
        'marker_cons' => 'decimal:4',
        'lay_weight' => 'decimal:4',
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function jobOrder() {
        return $this->belongsTo(JobOrder::class, 'job_no', 'job_no');
    }

    public function batch() {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function location() {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function floor() {
        return $this->belongsTo(Floor::class, 'floor_id');
    }

    public function cuttingDetails() {
        return $this->hasMany(CuttingPlanDetail::class, 'mst_id');
    }

    // Auto-generate cutting number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->cutting_no)) {
                $model->cutting_no = static::generateCuttingNumber($model->company_id);
            }
        });
    }

    public static function generateCuttingNumber($companyId) {
        $prefix = 'CUT-' . date('y');

        $lastCutting = static::where('company_id', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('cutting_no_prefix_num', 'desc')
            ->first();

        $nextNum = $lastCutting ? $lastCutting->cutting_no_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
```

This completes the comprehensive Production Planning documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for production planning operations.
