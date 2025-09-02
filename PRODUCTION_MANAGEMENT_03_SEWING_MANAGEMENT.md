# Production Management Module - Sewing Management Sub-module

## Overview
The Sewing Management module handles all sewing floor operations from input to output tracking. It consists of four main components: Sewing Input, Sewing Output, Line Planning, and Production Monitoring. This system manages line allocation, operator assignment, production tracking, efficiency monitoring, quality control, and work-in-progress (WIP) management.

## Sewing Input Form Structure

### Master Form: `sewing_input_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from sewing_input.php line 89
form_validation('cbo_company_name*txt_order_no*cbo_sewing_company*txt_sewing_date*txt_input_qnty','Company Name*Order No*Sewing Company*Sewing Date*Input Quantity')
```

#### Complete Sewing Input Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads location/floor | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Order selection |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | - | hidden | Order ID reference |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | - | onChange loads country | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | - | onChange loads data | Country selection |
| **Buyer Name** | `txt_buyer_name` | text_boxes | No | - | readonly | Buyer name (auto-populated) |
| **Style Ref** | `txt_style_no` | text_boxes | No | - | readonly | Style reference (auto-populated) |
| **Job Number** | `txt_job_no` | text_boxes | No | - | readonly | Job number (auto-populated) |
| **Shipment Date** | `txt_shipment_date` | text_boxes | No | - | readonly | Shipment date (auto-populated) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | - | readonly | Order quantity (auto-populated) |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange loads sewing company | Production source |
| **Sewing Company** | `cbo_sewing_company` | dropdown | **Yes** | - | onChange loads location | Sewing company |
| **Location** | `cbo_location` | dropdown | No | - | onChange loads floor | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | - | onChange loads sewing line | Floor selection |
| **Sewing Date** | `txt_sewing_date` | datepicker | **Yes** | - | onChange loads sewing line | Sewing date |
| **Sewing Line** | `cbo_sewing_line` | dropdown | No | - | - | Sewing line selection |
| **Challan No** | `txt_challan` | text_boxes | No | - | - | Challan number |
| **Input Quantity** | `txt_input_qnty` | text_boxes_numeric | **Yes** | - | onKeyUp="fn_total()" | Input quantity |
| **Receive Quantity** | `txt_receive_qnty` | text_boxes_numeric | No | - | readonly | Receive quantity (auto-calculated) |
| **Cumulative Input** | `txt_cumul_input_qty` | text_boxes_numeric | No | - | readonly | Cumulative input quantity |
| **Yet to Input** | `txt_yet_to_input` | text_boxes_numeric | No | - | readonly | Yet to input quantity |
| **Remarks** | `txt_remark` | text_boxes | No | - | - | General remarks |

### Color/Size Breakdown Fields (Dynamic)

| Field Name | HTML ID Pattern | Type | Description |
|------------|-----------------|------|-------------|
| **Color** | `colSize_{i}` | text_boxes | Color name (readonly) |
| **Size** | `colSizeUpQty_{i}` | text_boxes_numeric | Size quantity input |
| **PO Quantity** | `colSizePoQty_{i}` | text_boxes_numeric | PO quantity (readonly) |
| **Plan Cut Quantity** | `colSizePlanCutQty_{i}` | text_boxes_numeric | Plan cut quantity (readonly) |

## Sewing Output Form Structure

### Master Form: `sewing_output_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from sewing_output.php line 104
form_validation('cbo_company_name*txt_order_no*cbo_sewing_company*txt_sewing_date*txt_sewing_qty*txt_reporting_hour*txt_challan','Company Name*Order No*Sewing Company*Sewing Date*Sewing Quantity*Reporting Hour*Challan')
```

#### Complete Sewing Output Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads location/floor | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Order selection |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | - | hidden | Order ID reference |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | - | onChange loads country | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | - | onChange loads data | Country selection |
| **Buyer Name** | `txt_buyer_name` | text_boxes | No | - | readonly | Buyer name (auto-populated) |
| **Style Ref** | `txt_style_no` | text_boxes | No | - | readonly | Style reference (auto-populated) |
| **Job Number** | `txt_job_no` | text_boxes | No | - | readonly | Job number (auto-populated) |
| **Shipment Date** | `txt_shipment_date` | text_boxes | No | - | readonly | Shipment date (auto-populated) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | - | readonly | Order quantity (auto-populated) |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange loads sewing company | Production source |
| **Sewing Company** | `cbo_sewing_company` | dropdown | **Yes** | - | onChange loads location | Sewing company |
| **Location** | `cbo_location` | dropdown | No | - | onChange loads floor | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | - | onChange loads sewing line | Floor selection |
| **Sewing Date** | `txt_sewing_date` | datepicker | **Yes** | - | onChange loads sewing line | Sewing date |
| **Produced By** | `cbo_produced_by` | dropdown | No | - | - | Produced by (Operator/Line) |
| **Sewing Line** | `cbo_sewing_line` | dropdown | No | - | - | Sewing line selection |
| **Reporting Hour** | `txt_reporting_hour` | dropdown | **Yes** | - | - | Reporting hour |
| **Supervisor** | `txt_super_visor` | text_boxes | No | - | - | Supervisor name |
| **Challan No** | `txt_challan` | text_boxes | **Yes** | - | - | Challan number |
| **Sewing Quantity** | `txt_sewing_qty` | text_boxes_numeric | **Yes** | - | onKeyUp="fn_total()" | Sewing quantity |
| **Reject Quantity** | `txt_reject_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Reject quantity |
| **Alter Quantity** | `txt_alter_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Alter quantity |
| **Spot Quantity** | `txt_spot_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Spot quantity |
| **Input Quantity** | `txt_input_quantity` | text_boxes_numeric | No | - | readonly | Input quantity (auto-populated) |
| **Cumulative Sewing** | `txt_cumul_sewing_qty` | text_boxes_numeric | No | - | readonly | Cumulative sewing quantity |
| **Yet to Sewing** | `txt_yet_to_sewing` | text_boxes_numeric | No | - | readonly | Yet to sewing quantity |
| **Remarks** | `txt_remark` | text_boxes | No | - | - | General remarks |

### Quality Control Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Defect Type ID** | `defect_type_id` | text_boxes | Hidden defect type reference |
| **All Defect ID** | `all_defect_id` | text_boxes | Hidden all defect reference |
| **Save Data** | `save_data` | text_boxes | Hidden save data |
| **Save Data Spot** | `save_dataSpot` | text_boxes | Hidden spot save data |
| **All Spot Defect ID** | `allSpot_defect_id` | text_boxes | Hidden spot defect reference |
| **Defect Spot Type ID** | `defectSpot_type_id` | text_boxes | Hidden spot defect type reference |

## Database Schema

### Primary Table: `pro_garments_production_mst` (Production Master)

```sql
CREATE TABLE pro_garments_production_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    garments_nature INT,
    challan_no VARCHAR(100),
    po_break_down_id INT NOT NULL,
    item_number_id INT NOT NULL,
    country_id INT NOT NULL,
    production_source INT NOT NULL,
    serving_company INT NOT NULL,
    location INT,
    production_date DATE NOT NULL,
    production_hour VARCHAR(10),
    production_quantity DECIMAL(12,4) NOT NULL,
    production_type INT NOT NULL, -- 4=Sewing Input, 5=Sewing Output
    entry_break_down_type INT,
    break_down_type_rej INT,
    production_source INT,
    sewing_line INT,
    supervisor VARCHAR(100),
    carton_qty DECIMAL(12,4),
    remarks VARCHAR(500),
    floor_id INT,
    alter_qnty DECIMAL(12,4),
    reject_qnty DECIMAL(12,4),
    spot_qnty DECIMAL(12,4),
    total_produced DECIMAL(12,4),
    yet_to_produced DECIMAL(12,4),
    wo_order_id INT,
    currency_id INT,
    exchange_rate DECIMAL(12,4),
    rate DECIMAL(12,4),
    amount DECIMAL(12,2),
    prod_reso_allo TINYINT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (item_number_id) REFERENCES lib_garments_item(id),
    FOREIGN KEY (country_id) REFERENCES lib_country(id),
    FOREIGN KEY (serving_company) REFERENCES lib_company(id),
    FOREIGN KEY (location) REFERENCES lib_location(id),
    FOREIGN KEY (sewing_line) REFERENCES lib_sewing_line(id),
    FOREIGN KEY (floor_id) REFERENCES lib_prod_floor(id),
    INDEX idx_po_item_country (po_break_down_id, item_number_id, country_id),
    INDEX idx_production_date (production_date),
    INDEX idx_production_type (production_type),
    INDEX idx_sewing_line (sewing_line)
);
```

### Secondary Table: `pro_garments_production_dtls` (Production Details)

```sql
CREATE TABLE pro_garments_production_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    production_type INT NOT NULL,
    color_size_break_down_id INT NOT NULL,
    production_qnty DECIMAL(12,4),
    reject_qty DECIMAL(12,4),
    alter_qty DECIMAL(12,4),
    spot_qty DECIMAL(12,4),
    replace_qty DECIMAL(12,4),
    rectified_qty DECIMAL(12,4),
    bundle_qty DECIMAL(12,4),
    barcode_no VARCHAR(100),
    is_rescan TINYINT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES pro_garments_production_mst(id),
    FOREIGN KEY (color_size_break_down_id) REFERENCES wo_po_color_size_breakdown(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_color_size (color_size_break_down_id),
    INDEX idx_barcode (barcode_no)
);
```

### Sewing Line Table: `lib_sewing_line`

```sql
CREATE TABLE lib_sewing_line (
    id INT PRIMARY KEY AUTO_INCREMENT,
    line_name VARCHAR(100) NOT NULL,
    sewing_line_serial VARCHAR(100),
    company_name INT NOT NULL,
    location_name INT,
    floor_name INT,
    sewing_group VARCHAR(100),
    prod_resource_num VARCHAR(100),
    line_chief VARCHAR(100),
    active_machine INT,
    helper INT,
    iron_man INT,
    qi INT,
    operator INT,
    working_hour DECIMAL(10,2),
    target_per_hour DECIMAL(12,4),
    man_power INT,
    capacity_per_hour DECIMAL(12,4),
    capacity_per_day DECIMAL(12,4),
    line_efficiency DECIMAL(5,2),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_name) REFERENCES lib_company(id),
    FOREIGN KEY (location_name) REFERENCES lib_location(id),
    FOREIGN KEY (floor_name) REFERENCES lib_prod_floor(id),
    INDEX idx_company_location (company_name, location_name),
    INDEX idx_floor (floor_name)
);
```

### Defect Table: `pro_gmts_prod_dft` (Production Defects)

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

    FOREIGN KEY (mst_id) REFERENCES pro_garments_production_mst(id),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (defect_type_id) REFERENCES lib_defect_name(id),
    FOREIGN KEY (defect_point_id) REFERENCES lib_defect_name(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_po_breakdown (po_break_down_id),
    INDEX idx_defect_type (defect_type_id)
);
```

### Line Efficiency Table: `prod_resource_mst`

```sql
CREATE TABLE prod_resource_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_id INT NOT NULL,
    location_id INT,
    floor_id INT,
    line_number VARCHAR(100) NOT NULL,
    resource_num VARCHAR(100),
    line_chief VARCHAR(100),
    active_machine INT,
    pr_date DATE NOT NULL,
    man_power INT,
    operator INT,
    helper INT,
    working_hour DECIMAL(10,2),
    target_per_hour DECIMAL(12,4),
    target_efficiency DECIMAL(5,2),
    actual_production DECIMAL(12,4),
    actual_efficiency DECIMAL(5,2),
    line_chief VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (location_id) REFERENCES lib_location(id),
    FOREIGN KEY (floor_id) REFERENCES lib_prod_floor(id),
    INDEX idx_company_date (company_id, pr_date),
    INDEX idx_line_date (line_number, pr_date)
);
```

## Business Logic Examples

### 1. Sewing Input Validation
```javascript
function fnc_sewing_input_entry(operation) {
    if(operation == 2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*txt_order_no*cbo_sewing_company*txt_sewing_date*txt_input_qnty','Company Name*Order No*Sewing Company*Sewing Date*Input Quantity') == false) {
        return;
    }

    var current_date = '<? echo date("d-m-Y"); ?>';
    if(date_compare($('#txt_sewing_date').val(), current_date) == false) {
        alert("Sewing Date Can not Be Greater Than Current Date");
        return;
    }

    // Validate input quantity
    var input_qnty = $('#txt_input_qnty').val() * 1;
    var yet_to_input = $('#txt_yet_to_input').val() * 1;

    if(input_qnty > yet_to_input) {
        alert("Input quantity cannot exceed yet to input quantity");
        return;
    }

    if(input_qnty <= 0) {
        alert("Input quantity must be greater than zero");
        return;
    }

    // Color size breakdown validation
    var total_input = 0;
    var breakdown_error = false;

    $("input[name='colSizeUpQty[]']").each(function(index, element) {
        var qty = $(this).val() * 1;
        total_input += qty;
    });

    if(total_input != input_qnty) {
        alert("Total color size breakdown quantity must equal input quantity");
        return;
    }
}
```

### 2. Sewing Output Validation
```javascript
function fnc_sewing_output_entry(operation) {
    if(operation == 2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*txt_order_no*cbo_sewing_company*txt_sewing_date*txt_sewing_qty*txt_reporting_hour*txt_challan','Company Name*Order No*Sewing Company*Sewing Date*Sewing Quantity*Reporting Hour*Challan') == false) {
        return;
    }

    // Validate sewing quantity against input
    var sewing_qty = $('#txt_sewing_qty').val() * 1;
    var input_quantity = $('#txt_input_quantity').val() * 1;
    var yet_to_sewing = $('#txt_yet_to_sewing').val() * 1;

    if(sewing_qty > yet_to_sewing) {
        alert("Sewing quantity cannot exceed yet to sewing quantity");
        return;
    }

    if(sewing_qty <= 0) {
        alert("Sewing quantity must be greater than zero");
        return;
    }

    // Validate total quantities
    var reject_qnty = $('#txt_reject_qnty').val() * 1;
    var alter_qnty = $('#txt_alter_qnty').val() * 1;
    var spot_qnty = $('#txt_spot_qnty').val() * 1;
    var total_qty = sewing_qty + reject_qnty + alter_qnty + spot_qnty;

    // Check if defect data is required
    if(reject_qnty > 0 || alter_qnty > 0 || spot_qnty > 0) {
        var defect_data = $('#save_data').val();
        if(defect_data == '') {
            alert("Please enter defect details for reject/alter/spot quantities");
            return;
        }
    }
}
```

### 3. Line Efficiency Calculation
```javascript
function calculate_line_efficiency() {
    var target_per_hour = $('#txt_target_per_hour').val() * 1;
    var working_hour = $('#txt_working_hour').val() * 1;
    var actual_production = $('#txt_sewing_qty').val() * 1;
    var man_power = $('#txt_man_power').val() * 1;

    // Calculate target production
    var target_production = target_per_hour * working_hour;
    $('#txt_target_production').val(target_production);

    // Calculate efficiency
    if(target_production > 0) {
        var efficiency = (actual_production / target_production) * 100;
        $('#txt_efficiency').val(efficiency.toFixed(2));
    }

    // Calculate productivity per person
    if(man_power > 0) {
        var productivity = actual_production / man_power;
        $('#txt_productivity').val(productivity.toFixed(2));
    }
}
```

### 4. Defect Entry Management
```javascript
function add_defect_row(defect_type) {
    var row_num = $('#defect_table tbody tr').length + 1;

    var html = '<tr id="defectrow_' + row_num + '">';
    html += '<td>' + row_num + '</td>';
    html += '<td><select name="cbodefecttype[]" id="cbodefecttype_' + row_num + '" class="combo_boxes" style="width:120px" onChange="load_defect_point(' + row_num + ')">';
    html += '<option value="0">Select</option>';
    // Add defect type options
    html += '</select></td>';
    html += '<td><select name="cbodefectpoint[]" id="cbodefectpoint_' + row_num + '" class="combo_boxes" style="width:120px">';
    html += '<option value="0">Select</option>';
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

    // Update reject quantity
    $('#txt_reject_qnty').val(total_defect);

    // Recalculate totals
    fn_total();
}
```

### 5. Bundle Scanning
```javascript
function scan_bundle_barcode(barcode) {
    if(barcode != '') {
        var response = return_global_ajax_value(barcode, 'check_bundle_barcode', '', 'requires/sewing_output_controller');
        var response_data = response.split('**');

        if(response_data[0] == 1) {
            // Bundle found
            $('#txt_bundle_no').val(response_data[1]);
            $('#txt_bundle_qty').val(response_data[2]);
            $('#txt_color').val(response_data[3]);
            $('#txt_size').val(response_data[4]);

            // Add to production list
            add_bundle_to_production(response_data);
        } else {
            alert('Bundle barcode not found or already processed');
            $('#txt_bundle_barcode').val('');
        }
    }
}

function add_bundle_to_production(bundle_data) {
    var row_num = $('#bundle_list_view tbody tr').length + 1;

    var html = '<tr id="bundlerow_' + row_num + '">';
    html += '<td>' + row_num + '</td>';
    html += '<td>' + bundle_data[1] + '</td>'; // Bundle No
    html += '<td>' + bundle_data[3] + '</td>'; // Color
    html += '<td>' + bundle_data[4] + '</td>'; // Size
    html += '<td>' + bundle_data[2] + '</td>'; // Bundle Qty
    html += '<td><input type="text" name="txtproductionqty[]" id="txtproductionqty_' + row_num + '" value="' + bundle_data[2] + '" class="text_boxes_numeric" style="width:80px" onKeyUp="calculate_total_production()" /></td>';
    html += '<td><input type="text" name="txtrejectqty[]" id="txtrejectqty_' + row_num + '" class="text_boxes_numeric" style="width:80px" onKeyUp="calculate_total_production()" /></td>';
    html += '<td><input type="button" id="decreasebundle_' + row_num + '" name="decreasebundle[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(' + row_num + ');" /></td>';
    html += '</tr>';

    $('#bundle_list_view tbody').append(html);

    // Clear barcode field for next scan
    $('#txt_bundle_barcode').val('');
    $('#txt_bundle_barcode').focus();

    // Calculate totals
    calculate_total_production();
}
```

### 6. Production Calculation Functions
```javascript
function fn_total() {
    var sewing_qty = $('#txt_sewing_qty').val() * 1;
    var reject_qty = $('#txt_reject_qnty').val() * 1;
    var alter_qty = $('#txt_alter_qnty').val() * 1;
    var spot_qty = $('#txt_spot_qnty').val() * 1;

    var total_production = sewing_qty + reject_qty + alter_qty + spot_qty;
    $('#txt_total_production').val(total_production);

    // Calculate cumulative quantities
    var previous_sewing = $('#hidden_previous_sewing').val() * 1;
    var cumulative_sewing = previous_sewing + sewing_qty;
    $('#txt_cumul_sewing_qty').val(cumulative_sewing);

    // Calculate yet to sewing
    var input_quantity = $('#txt_input_quantity').val() * 1;
    var yet_to_sewing = input_quantity - cumulative_sewing;
    $('#txt_yet_to_sewing').val(yet_to_sewing);
}

function calculate_total_production() {
    var total_production = 0;
    var total_reject = 0;
    var row_num = $('#bundle_list_view tbody tr').length;

    for(var i = 1; i <= row_num; i++) {
        var production_qty = $('#txtproductionqty_' + i).val() * 1;
        var reject_qty = $('#txtrejectqty_' + i).val() * 1;

        total_production += production_qty;
        total_reject += reject_qty;
    }

    $('#txt_sewing_qty').val(total_production);
    $('#txt_reject_qnty').val(total_reject);

    // Recalculate totals
    fn_total();
}
```

## Dropdown Options

### Production Source Options
```php
$knitting_source = array(1=>"In-house",3=>"Out-bound Subcontracting");
```

### Production Type Options
```php
$production_type = array(
    1 => "Cutting QC",
    2 => "Print/Embr Issue",
    3 => "Print/Embr Receive",
    4 => "Sewing Input",
    5 => "Sewing Output",
    7 => "Iron Entry",
    8 => "Packing and Finishing",
    9 => "Cutting Delivery",
    10 => "Iron Output",
    11 => "Poly Entry"
);
```

### Reporting Hour Options
```php
$reporting_hour = array(
    1 => "08:00",
    2 => "09:00",
    3 => "10:00",
    4 => "11:00",
    5 => "12:00",
    6 => "13:00",
    7 => "14:00",
    8 => "15:00",
    9 => "16:00",
    10 => "17:00",
    11 => "18:00",
    12 => "19:00",
    13 => "20:00",
    14 => "21:00",
    15 => "22:00",
    16 => "23:00"
);
```

### Defect Type Options (Sewing)
```php
$sewing_defect_type = array(
    1 => "Fabric Defect",
    2 => "Sewing Defect",
    3 => "Measurement Defect",
    4 => "Wash Defect"
);
```

### Sewing Defect Points
```php
$sewing_defect_point = array(
    1 => "Broken Stitch",
    2 => "Drop Stitch",
    3 => "Uneven Stitch",
    4 => "Open Seam",
    5 => "Skip Stitch",
    6 => "Loose Thread",
    7 => "Tension Loose",
    8 => "Tension Tight",
    9 => "Irregular Stitch",
    10 => "Puckering",
    11 => "Poor Shape",
    12 => "Needle Mark",
    13 => "Crease Mark",
    14 => "Dirty Spot",
    15 => "Oil Spot",
    16 => "Misalignment",
    17 => "Shading",
    18 => "Pleat",
    19 => "Twisting",
    20 => "Hole",
    21 => "Overlock/Overedge Stitch",
    22 => "Label Wrong/Mistake",
    23 => "Bartack Placement",
    24 => "Bartack Loose",
    25 => "Print Defect",
    26 => "Embroidery Defect",
    27 => "Measurement Error",
    28 => "Raw Edge",
    29 => "Run Off Stitching",
    30 => "Hi-Low",
    31 => "Slanted",
    32 => "Button Hole Defect",
    33 => "Button Sewing Defect",
    34 => "Zipper Defect",
    35 => "Velcro Defect"
);
```

### Produced By Options
```php
$produced_by = array(1=>"Operator",2=>"Line");
```

## Sample Data Examples

### Typical Sewing Input Entry
```
Company Name: ABC Garments Ltd.
Order Number: HM-PO-2024-001
Order ID: 12345
Garments Item: T-Shirt
Country: Bangladesh
Buyer Name: H&M
Style Ref: ST-001
Job Number: HM-JOB-001
Shipment Date: 2024-03-15
Order Quantity: 5000 pcs
Source: In-house
Sewing Company: ABC Garments Ltd.
Location: Factory-1
Floor: Sewing Floor-2
Sewing Date: 2024-01-25
Sewing Line: Line-05
Challan No: SIN-001
Input Quantity: 500 pcs
Receive Quantity: 500 pcs
Cumulative Input: 1500 pcs
Yet to Input: 3500 pcs
Remarks: First batch input for Line-05

Color/Size Breakdown:
Navy Blue - S: 50 pcs
Navy Blue - M: 150 pcs
Navy Blue - L: 200 pcs
Navy Blue - XL: 100 pcs
Total: 500 pcs
```

### Typical Sewing Output Entry
```
Company Name: ABC Garments Ltd.
Order Number: HM-PO-2024-001
Order ID: 12345
Garments Item: T-Shirt
Country: Bangladesh
Buyer Name: H&M
Style Ref: ST-001
Job Number: HM-JOB-001
Shipment Date: 2024-03-15
Order Quantity: 5000 pcs
Source: In-house
Sewing Company: ABC Garments Ltd.
Location: Factory-1
Floor: Sewing Floor-2
Sewing Date: 2024-01-25
Produced By: Line
Sewing Line: Line-05
Reporting Hour: 17:00
Supervisor: John Smith
Challan No: SOUT-001
Sewing Quantity: 480 pcs
Reject Quantity: 15 pcs
Alter Quantity: 5 pcs
Spot Quantity: 0 pcs
Input Quantity: 500 pcs
Cumulative Sewing: 1450 pcs
Yet to Sewing: 50 pcs
Remarks: Daily production completed

Quality Details:
Total Production: 500 pcs
Good Production: 480 pcs
Defective Production: 20 pcs
Production Efficiency: 96%

Defect Breakdown:
1. Broken Stitch: 8 pcs
2. Skip Stitch: 4 pcs
3. Puckering: 3 pcs
Total Defects: 15 pcs

Line Performance:
Target per Hour: 60 pcs
Working Hours: 8 hours
Target Production: 480 pcs
Actual Production: 480 pcs
Line Efficiency: 100%
```

### Typical Line Performance Data
```
Line Name: Line-05
Company: ABC Garments Ltd.
Location: Factory-1
Floor: Sewing Floor-2
Date: 2024-01-25

Line Configuration:
Line Chief: John Smith
Active Machines: 25
Operators: 20
Helpers: 5
Iron Man: 2
QI: 1
Total Manpower: 28

Performance Metrics:
Working Hours: 8 hours
Target per Hour: 60 pcs
Target per Day: 480 pcs
Actual Production: 480 pcs
Line Efficiency: 100%
Productivity per Person: 17.14 pcs/person

Quality Metrics:
Total Production: 500 pcs
Good Production: 480 pcs
Reject: 15 pcs
Alter: 5 pcs
Spot: 0 pcs
Quality Rate: 96%
Defect Rate: 4%
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/SewingProduction.php
class SewingProduction extends Model
{
    protected $table = 'pro_garments_production_mst';

    protected $fillable = [
        'garments_nature', 'challan_no', 'po_break_down_id', 'item_number_id',
        'country_id', 'production_source', 'serving_company', 'location',
        'production_date', 'production_hour', 'production_quantity',
        'production_type', 'entry_break_down_type', 'break_down_type_rej',
        'sewing_line', 'supervisor', 'carton_qty', 'remarks', 'floor_id',
        'alter_qnty', 'reject_qnty', 'spot_qnty', 'total_produced',
        'yet_to_produced', 'wo_order_id', 'currency_id', 'exchange_rate',
        'rate', 'amount', 'prod_reso_allo'
    ];

    protected $casts = [
        'production_date' => 'date',
        'production_quantity' => 'decimal:4',
        'alter_qnty' => 'decimal:4',
        'reject_qnty' => 'decimal:4',
        'spot_qnty' => 'decimal:4',
        'total_produced' => 'decimal:4',
        'yet_to_produced' => 'decimal:4',
        'carton_qty' => 'decimal:4',
        'exchange_rate' => 'decimal:4',
        'rate' => 'decimal:4',
        'amount' => 'decimal:2',
        'prod_reso_allo' => 'boolean',
    ];

    // Scopes for different production types
    public function scopeSewingInput($query) {
        return $query->where('production_type', 4);
    }

    public function scopeSewingOutput($query) {
        return $query->where('production_type', 5);
    }

    // Relationships
    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }

    public function garmentItem() {
        return $this->belongsTo(GarmentItem::class, 'item_number_id');
    }

    public function country() {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function servingCompany() {
        return $this->belongsTo(Company::class, 'serving_company');
    }

    public function locationInfo() {
        return $this->belongsTo(Location::class, 'location');
    }

    public function sewingLine() {
        return $this->belongsTo(SewingLine::class, 'sewing_line');
    }

    public function floor() {
        return $this->belongsTo(Floor::class, 'floor_id');
    }

    public function productionDetails() {
        return $this->hasMany(SewingProductionDetail::class, 'mst_id');
    }

    public function defects() {
        return $this->hasMany(ProductionDefect::class, 'mst_id');
    }

    // Calculate efficiency
    public function calculateEfficiency($targetProduction) {
        if ($targetProduction > 0) {
            return ($this->production_quantity / $targetProduction) * 100;
        }
        return 0;
    }

    // Calculate quality rate
    public function calculateQualityRate() {
        $totalProduction = $this->production_quantity + $this->reject_qnty + $this->alter_qnty + $this->spot_qnty;

        if ($totalProduction > 0) {
            return ($this->production_quantity / $totalProduction) * 100;
        }

        return 0;
    }

    // Get cumulative production
    public function getCumulativeProduction() {
        return static::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', $this->production_type)
            ->where('production_date', '<=', $this->production_date)
            ->sum('production_quantity');
    }
}

// app/Models/SewingProductionDetail.php
class SewingProductionDetail extends Model
{
    protected $table = 'pro_garments_production_dtls';

    protected $fillable = [
        'mst_id', 'production_type', 'color_size_break_down_id',
        'production_qnty', 'reject_qty', 'alter_qty', 'spot_qty',
        'replace_qty', 'rectified_qty', 'bundle_qty', 'barcode_no', 'is_rescan'
    ];

    protected $casts = [
        'production_qnty' => 'decimal:4',
        'reject_qty' => 'decimal:4',
        'alter_qty' => 'decimal:4',
        'spot_qty' => 'decimal:4',
        'replace_qty' => 'decimal:4',
        'rectified_qty' => 'decimal:4',
        'bundle_qty' => 'decimal:4',
        'is_rescan' => 'boolean',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(SewingProduction::class, 'mst_id');
    }

    public function colorSizeBreakdown() {
        return $this->belongsTo(ColorSizeBreakdown::class, 'color_size_break_down_id');
    }

    // Calculate total quantity
    public function getTotalQuantityAttribute() {
        return $this->production_qnty + $this->reject_qty + $this->alter_qty + $this->spot_qty;
    }
}

// app/Models/SewingLine.php
class SewingLine extends Model
{
    protected $table = 'lib_sewing_line';

    protected $fillable = [
        'line_name', 'sewing_line_serial', 'company_name', 'location_name',
        'floor_name', 'sewing_group', 'prod_resource_num', 'line_chief',
        'active_machine', 'helper', 'iron_man', 'qi', 'operator',
        'working_hour', 'target_per_hour', 'man_power', 'capacity_per_hour',
        'capacity_per_day', 'line_efficiency'
    ];

    protected $casts = [
        'working_hour' => 'decimal:2',
        'target_per_hour' => 'decimal:4',
        'capacity_per_hour' => 'decimal:4',
        'capacity_per_day' => 'decimal:4',
        'line_efficiency' => 'decimal:2',
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_name');
    }

    public function location() {
        return $this->belongsTo(Location::class, 'location_name');
    }

    public function floor() {
        return $this->belongsTo(Floor::class, 'floor_name');
    }

    public function productions() {
        return $this->hasMany(SewingProduction::class, 'sewing_line');
    }

    // Calculate daily target
    public function getDailyTargetAttribute() {
        return $this->target_per_hour * $this->working_hour;
    }

    // Calculate total manpower
    public function getTotalManpowerAttribute() {
        return $this->operator + $this->helper + $this->iron_man + $this->qi;
    }

    // Get line efficiency for a specific date
    public function getEfficiencyForDate($date) {
        $production = $this->productions()
            ->where('production_date', $date)
            ->where('production_type', 5) // Sewing Output
            ->sum('production_quantity');

        $target = $this->daily_target;

        if ($target > 0) {
            return ($production / $target) * 100;
        }

        return 0;
    }
}

// app/Models/ProductionDefect.php
class ProductionDefect extends Model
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
    public function production() {
        return $this->belongsTo(SewingProduction::class, 'mst_id');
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

    // Scope for sewing defects
    public function scopeSewing($query) {
        return $query->whereIn('production_type', [4, 5]); // Sewing Input/Output
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/SewingInputRequest.php
class SewingInputRequest extends FormRequest
{
    public function rules()
    {
        return [
            'po_break_down_id' => 'required|exists:wo_po_break_down,id',
            'item_number_id' => 'required|exists:lib_garments_item,id',
            'country_id' => 'required|exists:lib_country,id',
            'production_source' => 'required|integer|in:1,3',
            'serving_company' => 'required|exists:lib_company,id',
            'production_date' => 'required|date|before_or_equal:today',
            'production_quantity' => 'required|numeric|min:0.01',
            'location' => 'nullable|exists:lib_location,id',
            'floor_id' => 'nullable|exists:lib_prod_floor,id',
            'sewing_line' => 'nullable|exists:lib_sewing_line,id',
            'challan_no' => 'nullable|string|max:100',
            'remarks' => 'nullable|string|max:500',

            // Color size breakdown validation
            'color_size_details' => 'required|array|min:1',
            'color_size_details.*.color_size_break_down_id' => 'required|exists:wo_po_color_size_breakdown,id',
            'color_size_details.*.production_qnty' => 'required|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate total quantity matches breakdown
            $totalBreakdown = collect($this->color_size_details ?? [])
                ->sum('production_qnty');

            if ($totalBreakdown != $this->production_quantity) {
                $validator->errors()->add(
                    'production_quantity',
                    'Production quantity must equal total color size breakdown quantity'
                );
            }

            // Validate against yet to input quantity
            if ($this->has('po_break_down_id') && $this->has('item_number_id') && $this->has('country_id')) {
                $yetToInput = $this->calculateYetToInput();
                if ($this->production_quantity > $yetToInput) {
                    $validator->errors()->add(
                        'production_quantity',
                        'Input quantity cannot exceed yet to input quantity: ' . $yetToInput
                    );
                }
            }
        });
    }

    private function calculateYetToInput()
    {
        // Calculate yet to input based on order quantity and previous inputs
        $orderQty = PoBreakdown::find($this->po_break_down_id)->po_quantity ?? 0;
        $previousInput = SewingProduction::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', 4) // Sewing Input
            ->sum('production_quantity');

        return $orderQty - $previousInput;
    }
}

// app/Http/Requests/SewingOutputRequest.php
class SewingOutputRequest extends FormRequest
{
    public function rules()
    {
        return [
            'po_break_down_id' => 'required|exists:wo_po_break_down,id',
            'item_number_id' => 'required|exists:lib_garments_item,id',
            'country_id' => 'required|exists:lib_country,id',
            'production_source' => 'required|integer|in:1,3',
            'serving_company' => 'required|exists:lib_company,id',
            'production_date' => 'required|date|before_or_equal:today',
            'production_hour' => 'required|string',
            'production_quantity' => 'required|numeric|min:0.01',
            'reject_qnty' => 'nullable|numeric|min:0',
            'alter_qnty' => 'nullable|numeric|min:0',
            'spot_qnty' => 'nullable|numeric|min:0',
            'location' => 'nullable|exists:lib_location,id',
            'floor_id' => 'nullable|exists:lib_prod_floor,id',
            'sewing_line' => 'nullable|exists:lib_sewing_line,id',
            'supervisor' => 'nullable|string|max:100',
            'challan_no' => 'required|string|max:100',
            'remarks' => 'nullable|string|max:500',

            // Defect details validation
            'defects' => 'nullable|array',
            'defects.*.defect_type_id' => 'required|exists:lib_defect_name,id',
            'defects.*.defect_point_id' => 'required|exists:lib_defect_name,id',
            'defects.*.defect_qty' => 'required|numeric|min:0.01',
            'defects.*.bundle_no' => 'nullable|string|max:100',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate against yet to sewing quantity
            if ($this->has('po_break_down_id') && $this->has('item_number_id') && $this->has('country_id')) {
                $yetToSewing = $this->calculateYetToSewing();
                if ($this->production_quantity > $yetToSewing) {
                    $validator->errors()->add(
                        'production_quantity',
                        'Sewing quantity cannot exceed yet to sewing quantity: ' . $yetToSewing
                    );
                }
            }

            // Validate defect quantities
            $rejectQty = $this->reject_qnty ?? 0;
            $alterQty = $this->alter_qnty ?? 0;
            $spotQty = $this->spot_qnty ?? 0;

            if (($rejectQty > 0 || $alterQty > 0 || $spotQty > 0) && empty($this->defects)) {
                $validator->errors()->add(
                    'defects',
                    'Defect details are required when reject/alter/spot quantities are entered'
                );
            }

            // Validate total defect quantity
            if (!empty($this->defects)) {
                $totalDefectQty = collect($this->defects)->sum('defect_qty');
                $totalRejectAlterSpot = $rejectQty + $alterQty + $spotQty;

                if ($totalDefectQty != $totalRejectAlterSpot) {
                    $validator->errors()->add(
                        'defects',
                        'Total defect quantity must equal reject + alter + spot quantities'
                    );
                }
            }
        });
    }

    private function calculateYetToSewing()
    {
        // Calculate yet to sewing based on input quantity and previous outputs
        $inputQty = SewingProduction::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', 4) // Sewing Input
            ->sum('production_quantity');

        $previousOutput = SewingProduction::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', 5) // Sewing Output
            ->sum('production_quantity');

        return $inputQty - $previousOutput;
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/SewingProductionController.php
class SewingProductionController extends Controller
{
    public function sewingInputCreate()
    {
        $companies = Company::active()->get();
        $garmentItems = GarmentItem::active()->get();
        $countries = Country::active()->get();
        $productionSources = config('constants.knitting_source');

        return view('production.sewing.input.create', compact(
            'companies', 'garmentItems', 'countries', 'productionSources'
        ));
    }

    public function sewingInputStore(SewingInputRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create sewing input master
            $sewingInput = SewingProduction::create([
                'po_break_down_id' => $request->po_break_down_id,
                'item_number_id' => $request->item_number_id,
                'country_id' => $request->country_id,
                'production_source' => $request->production_source,
                'serving_company' => $request->serving_company,
                'location' => $request->location,
                'production_date' => $request->production_date,
                'production_quantity' => $request->production_quantity,
                'production_type' => 4, // Sewing Input
                'sewing_line' => $request->sewing_line,
                'floor_id' => $request->floor_id,
                'challan_no' => $request->challan_no,
                'remarks' => $request->remarks,
            ]);

            // Create color size breakdown details
            foreach ($request->color_size_details as $detail) {
                SewingProductionDetail::create([
                    'mst_id' => $sewingInput->id,
                    'production_type' => 4,
                    'color_size_break_down_id' => $detail['color_size_break_down_id'],
                    'production_qnty' => $detail['production_qnty'],
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Sewing input saved successfully',
                'data' => $sewingInput
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function sewingOutputStore(SewingOutputRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create sewing output master
            $sewingOutput = SewingProduction::create([
                'po_break_down_id' => $request->po_break_down_id,
                'item_number_id' => $request->item_number_id,
                'country_id' => $request->country_id,
                'production_source' => $request->production_source,
                'serving_company' => $request->serving_company,
                'location' => $request->location,
                'production_date' => $request->production_date,
                'production_hour' => $request->production_hour,
                'production_quantity' => $request->production_quantity,
                'production_type' => 5, // Sewing Output
                'reject_qnty' => $request->reject_qnty ?? 0,
                'alter_qnty' => $request->alter_qnty ?? 0,
                'spot_qnty' => $request->spot_qnty ?? 0,
                'sewing_line' => $request->sewing_line,
                'floor_id' => $request->floor_id,
                'supervisor' => $request->supervisor,
                'challan_no' => $request->challan_no,
                'remarks' => $request->remarks,
            ]);

            // Create color size breakdown details
            foreach ($request->color_size_details as $detail) {
                SewingProductionDetail::create([
                    'mst_id' => $sewingOutput->id,
                    'production_type' => 5,
                    'color_size_break_down_id' => $detail['color_size_break_down_id'],
                    'production_qnty' => $detail['production_qnty'],
                    'reject_qty' => $detail['reject_qty'] ?? 0,
                    'alter_qty' => $detail['alter_qty'] ?? 0,
                    'spot_qty' => $detail['spot_qty'] ?? 0,
                ]);
            }

            // Create defect records
            if (!empty($request->defects)) {
                foreach ($request->defects as $defect) {
                    ProductionDefect::create([
                        'mst_id' => $sewingOutput->id,
                        'production_type' => 5,
                        'po_break_down_id' => $request->po_break_down_id,
                        'defect_type_id' => $defect['defect_type_id'],
                        'defect_point_id' => $defect['defect_point_id'],
                        'defect_qty' => $defect['defect_qty'],
                        'bundle_no' => $defect['bundle_no'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Sewing output saved successfully',
                'data' => $sewingOutput
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function getLineEfficiency(Request $request)
    {
        $lineId = $request->line_id;
        $date = $request->date;

        $line = SewingLine::find($lineId);
        if (!$line) {
            return response()->json(['error' => 'Line not found'], 404);
        }

        $efficiency = $line->getEfficiencyForDate($date);
        $production = $line->productions()
            ->where('production_date', $date)
            ->where('production_type', 5)
            ->sum('production_quantity');

        return response()->json([
            'line_name' => $line->line_name,
            'target' => $line->daily_target,
            'production' => $production,
            'efficiency' => round($efficiency, 2)
        ]);
    }
}
```

This completes the comprehensive Sewing Management documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for sewing floor operations.
