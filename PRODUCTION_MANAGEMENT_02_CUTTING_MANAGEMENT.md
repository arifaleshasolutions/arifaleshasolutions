# Production Management Module - Cutting Management Sub-module

## Overview
The Cutting Management module handles all cutting room operations from marker making to bundle generation. It consists of four main components: Cutting Entry, Bundle Wise Cutting, Cutting QC, and Cutting Delivery. This system manages marker making, lay planning, fabric consumption calculations, bundle generation with barcode tracking, quality control, and wastage management.

## Cutting Entry Form Structure

### Master Form: `cutting_entry_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from cutting_entry.php
var required_fields = "cbo_company_name*txt_job_no*txt_entry_date*txt_end_date*txt_marker_length*txt_marker_width*txt_fabric_width*txt_gsm";
```

#### Complete Cutting Entry Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **System Number** | `txt_system_no` | text_boxes | **Yes** | - | readonly | Auto-generated system number |
| **Update ID** | `update_id` | text_boxes | **Yes** | - | hidden | Update reference ID |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads location/floor | Company selection |
| **Job Number** | `txt_job_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Job number selection |
| **Job Year** | `txt_job_year` | text_boxes | No | - | readonly | Job year |
| **Location Name** | `cbo_location_name` | dropdown | No | - | onChange loads floor | Location selection |
| **Floor Name** | `cbo_floor_name` | dropdown | No | - | - | Floor selection |
| **Table Number** | `txt_table_no` | text_boxes | No | - | - | Cutting table number |
| **Marker Length** | `txt_marker_length` | text_boxes_numeric | **Yes** | - | - | Marker length |
| **Marker Width** | `txt_marker_width` | text_boxes_numeric | **Yes** | - | - | Marker width |
| **Fabric Width** | `txt_fabric_width` | text_boxes_numeric | **Yes** | - | - | Fabric width |
| **GSM** | `txt_gsm` | text_boxes_numeric | **Yes** | - | - | GSM weight |
| **Batch Number** | `txt_batch_no` | text_boxes | No | - | readonly, onDblClick popup | Batch number |
| **Entry Date** | `txt_entry_date` | datepicker | **Yes** | - | - | Cutting start date |
| **In Time Hours** | `txt_in_time_hours` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | In time hours |
| **In Time Minutes** | `txt_in_time_minuties` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | In time minutes |
| **End Date** | `txt_end_date` | datepicker | **Yes** | - | - | Cutting end date |
| **Out Time Hours** | `txt_out_time_hours` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | Out time hours |
| **Out Time Minutes** | `txt_out_time_minuties` | text_boxes_numeric | No | 2 | onKeyUp="fnc_move_cursor()" | Out time minutes |
| **Width/Dia** | `cbo_width_dia` | dropdown | No | - | - | Width/Dia type |

### Cutting Details Form (Dynamic Table)

#### Order Details Fields

| Field Name | HTML ID Pattern | Type | Required | Description |
|------------|-----------------|------|----------|-------------|
| **Order Number** | `cboorderno_{i}` | dropdown | **Yes** | Order selection |
| **Country** | `cbocountryno_{i}` | dropdown | **Yes** | Country selection |
| **Color** | `cbocolor_{i}` | dropdown | **Yes** | Color selection |
| **Size** | `cbosize_{i}` | dropdown | **Yes** | Size selection |
| **Bundle Number** | `txtbundle_{i}` | text_boxes | **Yes** | Bundle number |
| **Number Start** | `txtnumberstart_{i}` | text_boxes_numeric | **Yes** | Bundle start number |
| **Number End** | `txtnumberend_{i}` | text_boxes_numeric | **Yes** | Bundle end number |
| **Bundle Quantity** | `txtbundleqty_{i}` | text_boxes_numeric | **Yes** | Bundle quantity |
| **Reject Quantity** | `txtrejectqty_{i}` | text_boxes_numeric | No | Reject quantity |
| **Replace Quantity** | `txtreplaceqty_{i}` | text_boxes_numeric | No | Replace quantity |
| **QC Pass Quantity** | `txtqcpassqty_{i}` | text_boxes_numeric | **Yes** | QC pass quantity |

## Bundle Wise Cutting Form Structure

### Master Form: `bundle_cutting_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for bundle cutting
var required_fields = "cbo_company_name*txt_cutting_no*txt_cutting_date*cbo_floor_name*txt_table_no";
```

#### Complete Bundle Cutting Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Cutting Number** | `txt_cutting_no` | text_boxes | **Yes** | Cutting number (popup) |
| **Cutting Date** | `txt_cutting_date` | datepicker | **Yes** | Cutting date |
| **Floor Name** | `cbo_floor_name` | dropdown | **Yes** | Floor selection |
| **Table Number** | `txt_table_no` | text_boxes | **Yes** | Table number |
| **Job Number** | `txt_job_no` | text_boxes | No | Job number (readonly) |
| **Batch Number** | `txt_batch_no` | text_boxes | No | Batch number (readonly) |
| **Marker Length** | `txt_marker_length` | text_boxes_numeric | No | Marker length (readonly) |
| **Marker Width** | `txt_marker_width` | text_boxes_numeric | No | Marker width (readonly) |
| **Fabric Width** | `txt_fabric_width` | text_boxes_numeric | No | Fabric width (readonly) |
| **GSM** | `txt_gsm` | text_boxes_numeric | No | GSM weight (readonly) |

### Bundle Generation Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Bundle Per Pcs** | `txt_bundle_pcs` | text_boxes_numeric | Pieces per bundle |
| **Number of Bundles** | `txt_number_of_bundle` | text_boxes_numeric | Total number of bundles |
| **Bundle Sequence** | `txt_bundle_sequence` | text_boxes_numeric | Bundle sequence number |

## Database Schema

### Primary Table: `pro_gmts_cutting_qc_mst` (Cutting QC Master)

```sql
CREATE TABLE pro_gmts_cutting_qc_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cut_qc_prefix VARCHAR(100),
    cut_qc_prefix_no INT,
    cutting_qc_no VARCHAR(100) NOT NULL UNIQUE,
    cutting_no VARCHAR(100) NOT NULL,
    location_id INT,
    floor_id INT,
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
    cutting_qc_date DATE NOT NULL,
    cutting_qc_time TIME,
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
    UNIQUE KEY unique_cutting_qc_no (cutting_qc_no),
    INDEX idx_cutting_no (cutting_no),
    INDEX idx_job_no (job_no),
    INDEX idx_company_date (company_id, cutting_qc_date)
);
```

### Secondary Table: `pro_gmts_cutting_qc_dtls` (Cutting QC Details)

```sql
CREATE TABLE pro_gmts_cutting_qc_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    order_id INT NOT NULL,
    country_id INT NOT NULL,
    color_id INT NOT NULL,
    size_id INT NOT NULL,
    color_size_id INT NOT NULL,
    bundle_no VARCHAR(100) NOT NULL,
    number_start INT NOT NULL,
    number_end INT NOT NULL,
    bundle_qty DECIMAL(12,4) NOT NULL,
    reject_qty DECIMAL(12,4),
    replace_qty DECIMAL(12,4),
    qc_pass_qty DECIMAL(12,4) NOT NULL,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES pro_gmts_cutting_qc_mst(id),
    FOREIGN KEY (order_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (country_id) REFERENCES lib_country(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    FOREIGN KEY (size_id) REFERENCES lib_size(id),
    FOREIGN KEY (color_size_id) REFERENCES wo_po_color_size_breakdown(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_order_id (order_id),
    INDEX idx_bundle_no (bundle_no),
    INDEX idx_color_size (color_id, size_id)
);
```

### Bundle Table: `ppl_cut_lay_bundle`

```sql
CREATE TABLE ppl_cut_lay_bundle (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    dtls_id INT NOT NULL,
    size_id INT NOT NULL,
    bundle_num_prefix VARCHAR(100),
    bundle_num_prefix_no INT,
    bundle_no VARCHAR(100) NOT NULL,
    number_start INT NOT NULL,
    number_end INT NOT NULL,
    size_qty DECIMAL(12,4) NOT NULL,
    country_type INT,
    country_id INT,
    roll_no INT,
    roll_id INT,
    pattern_no VARCHAR(100),
    is_excess TINYINT DEFAULT 0,
    order_id INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES ppl_cut_lay_mst(id),
    FOREIGN KEY (dtls_id) REFERENCES ppl_cut_lay_dtls(id),
    FOREIGN KEY (size_id) REFERENCES lib_size(id),
    FOREIGN KEY (country_id) REFERENCES lib_country(id),
    FOREIGN KEY (order_id) REFERENCES wo_po_break_down(id),
    UNIQUE KEY unique_bundle_no (bundle_no),
    INDEX idx_mst_dtls (mst_id, dtls_id),
    INDEX idx_order_id (order_id),
    INDEX idx_size_id (size_id)
);
```

### Bundle History Table: `ppl_cut_lay_bundle_history`

```sql
CREATE TABLE ppl_cut_lay_bundle_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cutting_no VARCHAR(100) NOT NULL,
    mst_id INT NOT NULL,
    dtls_id INT NOT NULL,
    total_bundle INT NOT NULL,
    inserted_by INT,
    insert_date DATETIME,
    
    FOREIGN KEY (mst_id) REFERENCES ppl_cut_lay_mst(id),
    FOREIGN KEY (dtls_id) REFERENCES ppl_cut_lay_dtls(id),
    INDEX idx_cutting_no (cutting_no),
    INDEX idx_mst_dtls (mst_id, dtls_id)
);
```

### Defect Table: `pro_gmts_prod_dft`

```sql
CREATE TABLE pro_gmts_prod_dft (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    production_type INT NOT NULL,
    po_break_down_id INT NOT NULL,
    defect_type_id INT NOT NULL,
    defect_point_id INT NOT NULL,
    defect_qty DECIMAL(12,4) NOT NULL,
    bundle_no VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES pro_gmts_cutting_qc_mst(id),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (defect_type_id) REFERENCES lib_defect_name(id),
    FOREIGN KEY (defect_point_id) REFERENCES lib_defect_name(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_po_breakdown (po_break_down_id),
    INDEX idx_bundle_no (bundle_no)
);
```

## Business Logic Examples

### 1. Cutting Entry Validation
```javascript
function fnc_cut_qc_info(operation) {
    if(operation == 2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*txt_job_no*txt_entry_date*txt_end_date*txt_marker_length*txt_marker_width*txt_fabric_width*txt_gsm','Company Name*Job No*Entry Date*End Date*Marker Length*Marker Width*Fabric Width*GSM') == false) {
        return;
    }

    var row_num = $('#emp_tab tbody tr').length;
    if(row_num < 1) {
        alert("Please add at least one cutting details");
        return;
    }

    // Validate cutting details
    for(var i = 1; i <= row_num; i++) {
        if(form_validation('cboorderno_' + i + '*cbocountryno_' + i + '*cbocolor_' + i + '*cbosize_' + i + '*txtbundle_' + i + '*txtnumberstart_' + i + '*txtnumberend_' + i + '*txtbundleqty_' + i + '*txtqcpassqty_' + i, 'Order No*Country*Color*Size*Bundle*Number Start*Number End*Bundle Qty*QC Pass Qty') == false) {
            return;
        }

        // Validate bundle quantity
        var bundle_qty = $('#txtbundleqty_' + i).val() * 1;
        var qc_pass_qty = $('#txtqcpassqty_' + i).val() * 1;
        var reject_qty = $('#txtrejectqty_' + i).val() * 1;
        var replace_qty = $('#txtreplaceqty_' + i).val() * 1;

        if(bundle_qty != (qc_pass_qty + reject_qty + replace_qty)) {
            alert("Bundle quantity must equal QC Pass + Reject + Replace quantity in row " + i);
            return;
        }

        // Validate number range
        var number_start = $('#txtnumberstart_' + i).val() * 1;
        var number_end = $('#txtnumberend_' + i).val() * 1;
        var calculated_qty = (number_end - number_start) + 1;

        if(calculated_qty != bundle_qty) {
            alert("Bundle quantity must match number range in row " + i);
            return;
        }
    }
}
```

### 2. Bundle Generation
```javascript
function fnc_bundle_report_qr_code(data) {
    var report_title = $("div.form_caption").html();
    print_report(data + '*' + report_title, "bundle_barcode", "requires/cutting_entry_controller");
}

function generate_bundle_no(i) {
    var bundle_per_pcs = $('#txt_bundle_pcs').val() * 1;
    var order_qty = $('#txtorderqty_' + i).val() * 1;

    if(bundle_per_pcs > 0 && order_qty > 0) {
        var number_of_bundle = Math.ceil(order_qty / bundle_per_pcs);
        $('#txt_number_of_bundle_' + i).val(number_of_bundle);

        // Generate bundle details
        var bundle_data = '';
        var start_num = 1;

        for(var j = 1; j <= number_of_bundle; j++) {
            var end_num = Math.min(start_num + bundle_per_pcs - 1, order_qty);
            var bundle_qty = end_num - start_num + 1;

            bundle_data += '<tr>';
            bundle_data += '<td>' + j + '</td>';
            bundle_data += '<td><input type="text" name="txtbundle[]" id="txtbundle_' + j + '" value="' + j + '" class="text_boxes" style="width:80px" readonly /></td>';
            bundle_data += '<td><input type="text" name="txtnumberstart[]" id="txtnumberstart_' + j + '" value="' + start_num + '" class="text_boxes_numeric" style="width:80px" readonly /></td>';
            bundle_data += '<td><input type="text" name="txtnumberend[]" id="txtnumberend_' + j + '" value="' + end_num + '" class="text_boxes_numeric" style="width:80px" readonly /></td>';
            bundle_data += '<td><input type="text" name="txtbundleqty[]" id="txtbundleqty_' + j + '" value="' + bundle_qty + '" class="text_boxes_numeric" style="width:80px" readonly /></td>';
            bundle_data += '</tr>';

            start_num = end_num + 1;
        }

        $('#bundle_list_view').html(bundle_data);
    }
}
```

### 3. Fabric Consumption Calculation
```javascript
function calculate_fabric_consumption() {
    var marker_length = $('#txt_marker_length').val() * 1;
    var marker_width = $('#txt_marker_width').val() * 1;
    var fabric_width = $('#txt_fabric_width').val() * 1;
    var gsm = $('#txt_gsm').val() * 1;
    var total_plies = 0;
    var total_marker_qty = 0;

    // Calculate total plies and marker quantity
    var row_num = $('#tbl_order_details tbody tr').length;
    for(var i = 1; i <= row_num; i++) {
        var plies = $('#txtplics_' + i).val() * 1;
        var marker_qty = $('#txtmarkerqty_' + i).val() * 1;

        total_plies += plies;
        total_marker_qty += marker_qty;
    }

    // Calculate fabric consumption
    var fabric_consumption_kg = (marker_length * fabric_width * total_plies * gsm) / 1000000;
    var fabric_consumption_yds = (marker_length * total_plies) / 0.9144;

    $('#txt_fabric_consumption_kg').val(fabric_consumption_kg.toFixed(4));
    $('#txt_fabric_consumption_yds').val(fabric_consumption_yds.toFixed(4));

    // Calculate wastage percentage
    var actual_consumption = $('#txt_actual_consumption').val() * 1;
    if(actual_consumption > 0) {
        var wastage_percent = ((actual_consumption - fabric_consumption_kg) / fabric_consumption_kg) * 100;
        $('#txt_wastage_percent').val(wastage_percent.toFixed(2));
    }
}
```

### 4. QC Defect Entry
```javascript
function add_defect_row(defect_type) {
    var row_num = $('#defect_table tbody tr').length + 1;

    var html = '<tr id="defectrow_' + row_num + '">';
    html += '<td>' + row_num + '</td>';
    html += '<td><select name="cbodefecttype[]" id="cbodefecttype_' + row_num + '" class="combo_boxes" style="width:120px">';
    html += '<option value="0">Select</option>';
    // Add defect type options
    html += '</select></td>';
    html += '<td><select name="cbodefectpoint[]" id="cbodefectpoint_' + row_num + '" class="combo_boxes" style="width:120px">';
    html += '<option value="0">Select</option>';
    // Add defect point options
    html += '</select></td>';
    html += '<td><input type="text" name="txtdefectqty[]" id="txtdefectqty_' + row_num + '" class="text_boxes_numeric" style="width:80px" onKeyUp="calculate_total_defect()" /></td>';
    html += '<td><input type="button" id="decreasedefect_' + row_num + '" name="decreasedefect[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(' + row_num + ');" /></td>';
    html += '</tr>';

    $('#defect_table tbody').append(html);
}

function calculate_total_defect() {
    var total_defect = 0;
    var row_num = $('#defect_table tbody tr').length;

    for(var i = 1; i <= row_num; i++) {
        var defect_qty = $('#txtdefectqty_' + i).val() * 1;
        total_defect += defect_qty;
    }

    $('#txt_total_defect').val(total_defect);

    // Calculate defect percentage
    var total_production = $('#txt_total_production').val() * 1;
    if(total_production > 0) {
        var defect_percent = (total_defect / total_production) * 100;
        $('#txt_defect_percent').val(defect_percent.toFixed(2));
    }
}
```

### 5. Bundle Barcode Generation
```javascript
function print_bundle_barcode() {
    var cutting_no = $('#txt_cutting_no').val();
    var company_id = $('#cbo_company_name').val();

    if(cutting_no == '') {
        alert('Please save cutting information first');
        return;
    }

    var data = cutting_no + '*' + company_id;
    var report_title = 'Bundle Barcode';

    print_report(data + '*' + report_title, "bundle_barcode_generation", "requires/cutting_entry_controller");
}

function scan_bundle_no(bundle_no) {
    if(bundle_no != '') {
        var response = return_global_ajax_value(bundle_no, 'check_bundle_no', '', 'requires/cutting_entry_controller');
        var response_data = response.split('**');

        if(response_data[0] == 1) {
            $('#txt_bundle_no').val(bundle_no);
            $('#txt_order_no').val(response_data[1]);
            $('#txt_country').val(response_data[2]);
            $('#txt_color').val(response_data[3]);
            $('#txt_size').val(response_data[4]);
            $('#txt_bundle_qty').val(response_data[5]);
        } else {
            alert('Bundle number not found');
            $('#txt_bundle_no').val('');
        }
    }
}
```

## Dropdown Options

### Width/Dia Type Options
```php
$fabric_typee = array(1=>"Open Width",2=>"Tubular",3=>"Needle Open");
```

### Defect Type Options
```php
$cutting_defect_type = array(1=>"Fabric Defect",2=>"Cutting Defect",3=>"Print Defect",4=>"Embroidery Defect");
```

### Defect Point Options
```php
$cutting_defect_point = array(
    1 => "Hole",
    2 => "Loop",
    3 => "Press Off",
    4 => "Lycra Out",
    5 => "Lycra Drop",
    6 => "Dust",
    7 => "Oil Spot",
    8 => "Fly Conta",
    9 => "Miss Print",
    10 => "Hairy",
    11 => "G.S.M Hole",
    12 => "Compacting Hole",
    13 => "Sinker Mark",
    14 => "Needle Mark",
    15 => "Crease Mark",
    16 => "Knot",
    17 => "Contamination",
    18 => "Neps",
    19 => "Needle Broken Mark",
    20 => "Thick & Thin",
    21 => "Rust Spot",
    22 => "Needle Mark",
    23 => "Setup",
    24 => "Pin Hole",
    25 => "Slub",
    26 => "Patta",
    27 => "Cut/Hole",
    28 => "Sinker Mark",
    29 => "Print Mis",
    30 => "Yarn Conta",
    31 => "Slub Hole",
    32 => "Softener Spot"
);
```

### Bundle Status Options
```php
$bundle_status = array(1=>"QC Pass",2=>"Alter",3=>"Reject",4=>"Replace");
```

## Sample Data Examples

### Typical Cutting Entry
```
System Number: CUT-QC-24-001 (Auto-generated)
Company Name: ABC Garments Ltd.
Job Number: HM-JOB-001
Job Year: 2024
Location Name: Factory-1
Floor Name: Cutting Floor
Table Number: T-001
Marker Length: 5.5 meters
Marker Width: 1.8 meters
Fabric Width: 60 inches
GSM: 180
Batch Number: BATCH-24-001
Entry Date: 2024-01-20
In Time: 08:00 AM
End Date: 2024-01-20
Out Time: 06:00 PM
Width/Dia: Open Width

Cutting Details:
1. Order No: HM-PO-2024-001
   Country: Bangladesh
   Color: Navy Blue
   Size: M
   Bundle: 001
   Number Start: 1
   Number End: 50
   Bundle Qty: 50 pcs
   Reject Qty: 2 pcs
   Replace Qty: 1 pcs
   QC Pass Qty: 47 pcs

2. Order No: HM-PO-2024-001
   Country: Bangladesh
   Color: Navy Blue
   Size: L
   Bundle: 002
   Number Start: 51
   Number End: 100
   Bundle Qty: 50 pcs
   Reject Qty: 1 pcs
   Replace Qty: 0 pcs
   QC Pass Qty: 49 pcs

Total Cut Quantity: 100 pcs
Total QC Pass: 96 pcs
Total Reject: 3 pcs
Total Replace: 1 pcs
Cutting Efficiency: 96%
```

### Typical Bundle Generation
```
Company Name: ABC Garments Ltd.
Cutting Number: CUT-24-001
Cutting Date: 2024-01-20
Floor Name: Cutting Floor
Table Number: T-001
Job Number: HM-JOB-001
Batch Number: BATCH-24-001
Marker Length: 5.5 meters
Marker Width: 1.8 meters
Fabric Width: 60 inches
GSM: 180

Bundle Configuration:
Bundle Per Pcs: 25
Number of Bundles: 40
Bundle Sequence: 001

Generated Bundles:
Bundle 001: Numbers 1-25 (25 pcs)
Bundle 002: Numbers 26-50 (25 pcs)
Bundle 003: Numbers 51-75 (25 pcs)
Bundle 004: Numbers 76-100 (25 pcs)
...
Bundle 040: Numbers 976-1000 (25 pcs)

Total Production: 1000 pcs
Total Bundles: 40
Average Bundle Size: 25 pcs
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/CuttingQc.php
class CuttingQc extends Model
{
    protected $table = 'pro_gmts_cutting_qc_mst';

    protected $fillable = [
        'cutting_qc_no', 'cutting_no', 'location_id', 'floor_id', 'table_no',
        'job_no', 'batch_id', 'company_id', 'entry_date', 'start_time',
        'end_date', 'end_time', 'marker_length', 'marker_width', 'fabric_width',
        'gsm', 'width_dia', 'cutting_qc_date', 'cutting_qc_time'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'end_date' => 'date',
        'cutting_qc_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'cutting_qc_time' => 'datetime:H:i',
        'marker_length' => 'decimal:2',
        'marker_width' => 'decimal:2',
        'fabric_width' => 'decimal:2',
        'gsm' => 'decimal:2',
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
        return $this->hasMany(CuttingQcDetail::class, 'mst_id');
    }

    public function defects() {
        return $this->hasMany(CuttingDefect::class, 'mst_id');
    }

    // Auto-generate cutting QC number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->cutting_qc_no)) {
                $model->cutting_qc_no = static::generateQcNumber($model->company_id);
            }
        });
    }

    public static function generateQcNumber($companyId) {
        $prefix = 'CUT-QC-' . date('y');

        $lastQc = static::where('company_id', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('cut_qc_prefix_no', 'desc')
            ->first();

        $nextNum = $lastQc ? $lastQc->cut_qc_prefix_no + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    // Calculate cutting efficiency
    public function calculateEfficiency() {
        $totalCut = $this->cuttingDetails->sum('bundle_qty');
        $totalPass = $this->cuttingDetails->sum('qc_pass_qty');

        if ($totalCut > 0) {
            return ($totalPass / $totalCut) * 100;
        }

        return 0;
    }

    // Calculate fabric consumption
    public function calculateFabricConsumption() {
        $totalPlies = $this->cuttingDetails->sum('bundle_qty');
        $consumptionKg = ($this->marker_length * $this->fabric_width * $totalPlies * $this->gsm) / 1000000;
        $consumptionYds = ($this->marker_length * $totalPlies) / 0.9144;

        return [
            'kg' => round($consumptionKg, 4),
            'yds' => round($consumptionYds, 4)
        ];
    }
}

// app/Models/CuttingQcDetail.php
class CuttingQcDetail extends Model
{
    protected $table = 'pro_gmts_cutting_qc_dtls';

    protected $fillable = [
        'mst_id', 'order_id', 'country_id', 'color_id', 'size_id',
        'color_size_id', 'bundle_no', 'number_start', 'number_end',
        'bundle_qty', 'reject_qty', 'replace_qty', 'qc_pass_qty'
    ];

    protected $casts = [
        'bundle_qty' => 'decimal:4',
        'reject_qty' => 'decimal:4',
        'replace_qty' => 'decimal:4',
        'qc_pass_qty' => 'decimal:4',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(CuttingQc::class, 'mst_id');
    }

    public function order() {
        return $this->belongsTo(PoBreakdown::class, 'order_id');
    }

    public function country() {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function size() {
        return $this->belongsTo(Size::class, 'size_id');
    }

    public function colorSize() {
        return $this->belongsTo(ColorSizeBreakdown::class, 'color_size_id');
    }

    // Validate bundle quantity
    protected static function boot() {
        parent::boot();

        static::saving(function ($model) {
            $total = $model->qc_pass_qty + $model->reject_qty + $model->replace_qty;
            if ($total != $model->bundle_qty) {
                throw new \Exception('Bundle quantity must equal QC Pass + Reject + Replace quantity');
            }

            // Validate number range
            $calculatedQty = ($model->number_end - $model->number_start) + 1;
            if ($calculatedQty != $model->bundle_qty) {
                throw new \Exception('Bundle quantity must match number range');
            }
        });
    }
}

// app/Models/Bundle.php
class Bundle extends Model
{
    protected $table = 'ppl_cut_lay_bundle';

    protected $fillable = [
        'mst_id', 'dtls_id', 'size_id', 'bundle_no', 'number_start',
        'number_end', 'size_qty', 'country_type', 'country_id',
        'roll_no', 'roll_id', 'pattern_no', 'is_excess', 'order_id'
    ];

    protected $casts = [
        'size_qty' => 'decimal:4',
        'is_excess' => 'boolean',
    ];

    // Relationships
    public function cuttingPlan() {
        return $this->belongsTo(CuttingPlan::class, 'mst_id');
    }

    public function cuttingDetail() {
        return $this->belongsTo(CuttingPlanDetail::class, 'dtls_id');
    }

    public function size() {
        return $this->belongsTo(Size::class, 'size_id');
    }

    public function country() {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function order() {
        return $this->belongsTo(PoBreakdown::class, 'order_id');
    }

    // Auto-generate bundle number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->bundle_no)) {
                $model->bundle_no = static::generateBundleNumber($model->mst_id);
            }
        });
    }

    public static function generateBundleNumber($mstId) {
        $lastBundle = static::where('mst_id', $mstId)
            ->orderBy('bundle_num_prefix_no', 'desc')
            ->first();

        $nextNum = $lastBundle ? $lastBundle->bundle_num_prefix_no + 1 : 1;

        return str_pad($nextNum, 6, '0', STR_PAD_LEFT);
    }

    // Generate barcode
    public function generateBarcode() {
        return $this->bundle_no . '-' . $this->size->size_name . '-' . $this->color->color_name;
    }
}

// app/Models/CuttingDefect.php
class CuttingDefect extends Model
{
    protected $table = 'pro_gmts_prod_dft';

    protected $fillable = [
        'mst_id', 'production_type', 'po_break_down_id', 'defect_type_id',
        'defect_point_id', 'defect_qty', 'bundle_no'
    ];

    protected $casts = [
        'defect_qty' => 'decimal:4',
    ];

    // Relationships
    public function cuttingQc() {
        return $this->belongsTo(CuttingQc::class, 'mst_id');
    }

    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }

    public function defectType() {
        return $this->belongsTo(DefectType::class, 'defect_type_id');
    }

    public function defectPoint() {
        return $this->belongsTo(DefectPoint::class, 'defect_point_id');
    }

    // Scope for cutting defects
    public function scopeCutting($query) {
        return $query->where('production_type', 1); // 1 = Cutting
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/CuttingQcRequest.php
class CuttingQcRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_id' => 'required|exists:lib_company,id',
            'job_no' => 'required|exists:wo_po_details_master,job_no',
            'cutting_no' => 'required|string|max:100',
            'entry_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:entry_date',
            'marker_length' => 'required|numeric|min:0.01',
            'marker_width' => 'required|numeric|min:0.01',
            'fabric_width' => 'required|numeric|min:0.01',
            'gsm' => 'required|numeric|min:0.01',
            'cutting_qc_date' => 'required|date',
            'location_id' => 'nullable|exists:lib_location,id',
            'floor_id' => 'nullable|exists:lib_prod_floor,id',

            // Cutting details validation
            'cutting_details' => 'required|array|min:1',
            'cutting_details.*.order_id' => 'required|exists:wo_po_break_down,id',
            'cutting_details.*.country_id' => 'required|exists:lib_country,id',
            'cutting_details.*.color_id' => 'required|exists:lib_color,id',
            'cutting_details.*.size_id' => 'required|exists:lib_size,id',
            'cutting_details.*.bundle_no' => 'required|string|max:100',
            'cutting_details.*.number_start' => 'required|integer|min:1',
            'cutting_details.*.number_end' => 'required|integer|min:1',
            'cutting_details.*.bundle_qty' => 'required|numeric|min:0.01',
            'cutting_details.*.qc_pass_qty' => 'required|numeric|min:0',
            'cutting_details.*.reject_qty' => 'nullable|numeric|min:0',
            'cutting_details.*.replace_qty' => 'nullable|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate cutting details
            if ($this->has('cutting_details')) {
                foreach ($this->cutting_details as $index => $detail) {
                    // Validate bundle quantity calculation
                    $bundleQty = $detail['bundle_qty'] ?? 0;
                    $qcPassQty = $detail['qc_pass_qty'] ?? 0;
                    $rejectQty = $detail['reject_qty'] ?? 0;
                    $replaceQty = $detail['replace_qty'] ?? 0;

                    if ($bundleQty != ($qcPassQty + $rejectQty + $replaceQty)) {
                        $validator->errors()->add(
                            "cutting_details.{$index}.bundle_qty",
                            'Bundle quantity must equal QC Pass + Reject + Replace quantity'
                        );
                    }

                    // Validate number range
                    $numberStart = $detail['number_start'] ?? 0;
                    $numberEnd = $detail['number_end'] ?? 0;
                    $calculatedQty = ($numberEnd - $numberStart) + 1;

                    if ($calculatedQty != $bundleQty) {
                        $validator->errors()->add(
                            "cutting_details.{$index}.bundle_qty",
                            'Bundle quantity must match number range'
                        );
                    }

                    // Validate number end is greater than start
                    if ($numberEnd <= $numberStart) {
                        $validator->errors()->add(
                            "cutting_details.{$index}.number_end",
                            'Number end must be greater than number start'
                        );
                    }
                }
            }
        });
    }

    public function messages()
    {
        return [
            'company_id.required' => 'Company Name is required',
            'job_no.required' => 'Job Number is required',
            'cutting_no.required' => 'Cutting Number is required',
            'entry_date.required' => 'Entry Date is required',
            'end_date.required' => 'End Date is required',
            'end_date.after_or_equal' => 'End Date must be after or equal to Entry Date',
            'marker_length.required' => 'Marker Length is required',
            'marker_width.required' => 'Marker Width is required',
            'fabric_width.required' => 'Fabric Width is required',
            'gsm.required' => 'GSM is required',
            'cutting_details.required' => 'At least one cutting detail is required',
            'cutting_details.*.bundle_no.required' => 'Bundle Number is required',
            'cutting_details.*.bundle_qty.required' => 'Bundle Quantity is required',
            'cutting_details.*.qc_pass_qty.required' => 'QC Pass Quantity is required',
        ];
    }
}
```

This completes the comprehensive Cutting Management documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for cutting room operations.
