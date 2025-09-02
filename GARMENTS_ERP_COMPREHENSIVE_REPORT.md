# Comprehensive Garments ERP System Analysis Report

## Executive Summary

This document provides a detailed analysis of the existing Garments ERP system built in raw PHP. The system is a comprehensive enterprise resource planning solution specifically designed for garment manufacturing companies, covering the complete business workflow from quotation to shipment.

## System Architecture

### Technology Stack
- **Backend**: Raw PHP (10+ years old codebase)
- **Database**: MySQL (Primary), with support for MSSQL and Oracle
- **Frontend**: HTML, CSS, JavaScript, jQuery
- **Database Name**: `logic_erp_3rd_version`
- **Session Management**: PHP Sessions
- **Authentication**: Custom user authentication with IP-based access control

### Database Configuration
```php
// Database Connection Details
$db_type = 0; // 0=MySQL, 1=MSSQL, 2=Oracle
$server = 'localhost';
$user = 'root';
$password = '';
$database = 'logic_erp_3rd_version';
```

## Core System Features

### 1. User Management & Security
- **User Authentication**: Session-based login system
- **Role-based Access Control**: Multi-level user privileges
- **IP-based Security**: Access restricted by IP addresses
- **Menu System**: Dynamic menu generation based on user permissions

#### User Management Forms:
- **User Creation**: `tools/user_creation.php`
- **User Privileges**: `tools/user_previledge.php`
- **Password Management**: `tools/change_passwd.php`

#### Key Fields:
- User ID, Password, Full Name
- Designation, User Level
- Buyer Access, Unit Access
- IP Address restrictions
- Data Level Security
- Expiry Date

### 2. Order Management Module

#### 2.1 Quotation Management
**File**: `order/woven_order/quotation_entry.php`

**Key Form Fields**:
- Company Name, Buyer Name
- Style Reference, Style Description
- Product Department, Product Code
- Currency, Exchange Rate
- Agent, Offer Quantity, Region
- Color Range, Incoterm, Incoterm Place
- Machine/Line, Production/Line/Hour
- Costing Per, Quotation Date
- Estimated Ship Date, Factory
- Garments Nature, Order UOM
- Item Details, Set Breakdown
- Total Set Quantity, SMV
- Season, Inquiry ID

**Cost Components**:
- Fabric Cost, Trims Cost
- Embellishment Cost, Garments Wash
- Commercial Cost, Lab Test
- Inspection, CM Cost
- Freight, Courier Cost
- Certificate Cost, Operating Expense
- Depreciation & Amortization
- Interest, Income Tax

#### 2.2 Order Entry
**File**: `order/woven_order/woven_order_entry.php`

**Master Data Fields**:
- Job Number (Auto-generated)
- Company Name, Location Name
- Buyer Name, Style Reference
- Style Description, Product Department
- Product Code, Sub Department
- Currency, Agent, Client
- Repeat Number, Region
- Item Category, Team Leader
- Dealing Merchant, Packing
- Remarks, Ship Mode
- Order UOM, Item Details
- Set Breakdown, Total Set Quantity
- SMV, Quotation ID, Season
- Factory Merchant

**Order Details Fields**:
- PO Number, PO Received Date
- Public Shipment Date, Original Shipment Date
- Factory Received Date, PO Quantity
- Average Price, Amount
- Excess Cut %, Plan Cut Quantity
- Status, Details Remarks
- Delay For, Packing (PO Level)
- Grouping, Projected PO
- TNA Task

#### 2.3 Pre-Cost Entry
**File**: `order/woven_order/pre_cost_entry.php`

**Key Fields**:
- Job Number, Costing Date
- Incoterm, Incoterm Place
- Machine/Line, Production/Line/Hour
- Costing Per, Exchange Rate
- Sewing SMV, Cutting SMV
- Sewing Efficiency %, Cutting Efficiency %
- Efficiency Wastage %

**Cost Breakdown**:
- Fabric Cost, Trims Cost
- Embellishment Cost, Wash Cost
- Commercial Cost, Commission
- Lab Test, Inspection
- CM Cost, Freight
- Courier Cost, Certificate Cost
- Operating Expense, Depreciation
- Interest, Income Tax

#### 2.4 Fabric Booking
**File**: `order/woven_order/fabric_booking.php`

**Booking Fields**:
- Booking Number, Booking Date
- Company, Buyer, Job Number
- Booking Month, Supplier
- Currency, Exchange Rate
- Source, Pay Mode
- Booking Percent, Colar/Cuff Percent
- Delivery Date, Quality Label
- Attention, Remarks

#### 2.5 Trims Booking
**File**: `order/woven_order/trims_booking.php`

**Booking Details**:
- Booking Number, Booking Date
- Company, Buyer, Job Number
- Booking Month, Supplier
- Currency, Exchange Rate
- Source, Pay Mode
- Delivery Date, Attention
- Remarks, Ready to Approved

### 3. Inventory Management Module

#### 3.1 Yarn Management
**Files**: 
- `inventory/yarn_receive.php`
- `inventory/yarn_issue.php`

**Yarn Receive Fields**:
- MRR Number, Company Name
- Receive Basis, Receive Purpose
- Receive Date, Challan Number
- Store Name, LC Number
- Supplier, Currency, Exchange Rate
- Source, WO/PI Number
- Yarn Count, Composition (1st & 2nd)
- Yarn Type, Color, Yarn Lot
- Brand, Receive Quantity, Rate
- Average Rate, Dyeing Charge
- ILE %, UOM, Amount
- Number of Bags, Product Code
- Room, Rack, Shelf, Bin/Box
- Cone per Bag, Weight per Bag
- Weight per Cone, Remarks

**Yarn Issue Fields**:
- System Number, Company Name
- Issue Basis, Issue Purpose
- Issue Date, Booking Number
- Location, Knitting Source
- Knitting Company, Supplier
- Store Name, Challan Number
- Loan Party, Buyer Name
- Style Reference, Buyer Job Number
- Sample Type, Remarks
- Lot Number, Yarn Count
- Color, Composition, Brand
- Yarn Type, Dyeing Color
- Current Stock, Issue Quantity
- Returnable Quantity, UOM
- Storage Details (Room, Rack, Shelf, Bin)

#### 3.2 Grey Fabric Management
**File**: `inventory/grey_fabric/grey_fabric_receive.php`

**Key Fields**:
- System ID, Company
- Receive Basis, Receive Date
- Challan Number, Store Name
- Knitting Source, Knitting Company
- Location, Yarn Issue Challan Number
- Body Part, Fabric Description
- GSM, Width, Receive Quantity
- Rate, Amount, UOM
- Number of Roll, Remarks
- Yarn Lot, Yarn Count
- Brand, Shift Name
- Machine Number, Room, Rack, Shelf

#### 3.3 Finish Fabric Management
**File**: `inventory/finish_fabric/knit_finish_fabric_receive.php`

**Key Fields**:
- System ID, Company
- Receive Basis, Receive Date
- Challan Number, WO/PI/Production
- Dyeing Source, Dyeing Company
- Location, Store Name
- Body Part, Fabric Description
- GSM, Width, Color
- Batch Number, Receive Quantity
- Rate, Amount, Number of Roll
- Remarks, Floor, Room, Rack, Shelf

#### 3.4 General Store Management
**File**: `inventory/general_store/general_item_receive/spare_parts_and_machineries.php`

**Key Fields**:
- MRR Number, Company Name
- Receive Basis, Receive Date
- Challan Number, Store Name
- Supplier, Currency, Exchange Rate
- Source, WO/PI Number
- Item Category, Item Group
- Item Description, Item Size
- UOM, Receive Quantity
- Rate, Amount, Remarks

### 4. Production Management Module

#### 4.1 Production Planning
**Files**:
- `prod_planning/planning_board.php`
- `prod_planning/gsd_entry.php`

**GSD Entry Fields**:
- Company, PO Details ID
- Job Number, Order ID
- Garments Item, Working Hour
- Total SMV, Allowance
- SAM for Style, Operation Count
- Pitch Time, Day Target
- Man Power requirements

#### 4.2 Cutting Operations
**File**: `prod_planning/cutting_plan/cut_and_lay_entry.php`

**Cutting Plan Fields**:
- Job Number, Batch Number
- Company, Floor Name, Location
- Cutting Number, Table Number
- Entry Date, End Date
- Marker Length, Marker Width
- Fabric Width, GSM
- In Time, Out Time
- Width/Dia, Lay Weight
- Marker Consumption

**Order Details**:
- Order Number, Garments Item
- Ship Date, Color, Plies
- Order Quantity, Order Cut Number

#### 4.3 Sewing Operations
**Files**:
- `production/sewing_input.php`
- `production/sewing_output.php`

**Sewing Input Fields**:
- Company Name, Country
- Order Number, Buyer Name
- Style Number, Item Name
- Order Quantity, Source
- Sewing Company, Location
- Floor, Sewing Line
- Sewing Date, Challan
- Input Quantity, Remarks

**Sewing Output Fields**:
- Company Name, Order Number
- Buyer Name, Style Number
- Item Name, Order Quantity
- Source, Sewing Company
- Location, Floor, Sewing Line
- Sewing Date, Reporting Hour
- Supervisor, Sewing Quantity
- Reject Quantity, Alter Quantity
- Spot Quantity, Remarks

#### 4.4 Finishing Operations
**File**: `production/finishing_entry.php`

**Key Fields**:
- Company Name, Order Number
- Buyer Name, Style Number
- Item Name, Country
- Source, Working Company
- Location, Floor
- Finishing Date, Reporting Hour
- Finishing Quantity, Carton Quantity
- Remarks

### 5. Commercial Module

#### 5.1 Export Details
**Directory**: `commercial/export_details/`

#### 5.2 Import Details  
**Directory**: `commercial/import_details/`

#### 5.3 Work Orders
**Directory**: `commercial/work_order/`

### 6. Subcontract Management

**Files**:
- `subcontract_bill/sub_contract_order_entry.php`
- `subcontract_bill/sub_contract_material_issue.php`
- `subcontract_bill/sub_contract_material_return.php`

**Subcontract Order Fields**:
- Order Number, Company
- Party Name, Order Date
- Delivery Date, Currency
- Exchange Rate, Source
- Manual Cut Number, Job Number
- Order Quantity, Order UOM
- Rate, Amount, Remarks

### 7. Library/Master Data Module

#### 7.1 Company Details
**File**: `library/cost_center/company_details.php`

**Company Fields**:
- Group Name, Company Name
- Company Short Name, Service Cost Allocation
- Posting in Previous Year, Statutory Account
- CEO, CFO, Company Nature
- Core Business, Email, Website
- Account Code Length, Profit Center Affected
- Contact Person, Plot Number
- Level Number, Road Number
- Block Number, Country, Province
- City/Town, ZIP Code
- Trade License Number, Incorporation Number
- ERC Number, IRC Number
- EPB Registration Number, TIN Number
- VAT Number, Bangladesh Bank Registration
- Contact Number, Status

#### 7.2 Buyer Information
**File**: `library/contact_details/buyer_info.php`

**Buyer Fields**:
- Buyer Name, Short Name
- Contact Person, Exporter Reference
- Party Type, Designation
- Buyer Company, Country
- Website, Email
- Address (1st, 2nd, 3rd, 4th)
- Remarks, Buyer/Supplier
- Credit Limit Days, Credit Limit Amount
- Credit Limit Currency, Discount Method
- Security Deducted, VAT Deducted
- AIT Deducted, Sewing Efficiency (Marketing)
- Sewing Efficiency (Planning), Marketing Team

#### 7.3 Supplier Information
**File**: `library/contact_details/supplier_info.php`

**Supplier Fields**:
- Supplier Name, Short Name
- Contact Person, Contact Number
- Party Type, Designation
- Tag Company, Country
- Website, Email
- Address (1st, 2nd, 3rd, 4th)
- Buyer, Remarks
- Credit Limit Days, Credit Limit Amount
- Credit Limit Currency, Discount Method
- Security Deducted, VAT Deducted
- AIT Deducted, Individual
- Supplier Nature, Tag Buyer

#### 7.4 Item Creation
**File**: `library/item_details/item_creation.php`

**Item Fields**:
- Company Name, Item Category
- Item Group, Sub Group Code
- Sub Group Name, Item Code
- Item Description, Item Size
- Re-order Label, Minimum Label
- Maximum Label, Consumption UOM
- Item Account, Status

### 8. Reports Module

#### 8.1 Management Reports
**Directory**: `reports/management_report/`

#### 8.2 Library Reports
**Directory**: `reports/library_report/`

### 9. Tools & Administration

#### 9.1 System Tools
**Files**:
- `tools/backup_db.php` - Database backup
- `tools/restore_db.php` - Database restore
- `tools/user_creation.php` - User management
- `tools/user_previledge.php` - User privileges
- `tools/change_passwd.php` - Password management

### 10. Database Structure

#### Key Tables Identified:
- `wo_po_details_master` - Order master data
- `wo_price_quotation` - Quotation data
- `lib_company` - Company information
- `lib_buyer` - Buyer information
- `lib_supplier` - Supplier information
- `user_passwd` - User authentication
- `main_menu` - Menu structure
- `user_priv_mst` - User privileges
- `inv_receive_master` - Inventory receive master
- `inv_transaction` - Inventory transactions
- `product_details_master` - Product master
- `pro_garments_production_mst` - Production master

## System Workflow

### 1. Order Processing Flow
1. **Inquiry** → **Quotation** → **Order Entry** → **Pre-costing**
2. **Fabric Booking** → **Trims Booking** → **Production Planning**
3. **Material Procurement** → **Production** → **Finishing** → **Shipment**

### 2. Inventory Flow
1. **Purchase Requisition** → **Purchase Order** → **Material Receive**
2. **Quality Check** → **Store** → **Issue for Production**
3. **Production Consumption** → **Finished Goods** → **Delivery**

### 3. Production Flow
1. **Order Confirmation** → **Production Planning** → **Material Allocation**
2. **Cutting** → **Sewing Input** → **Sewing Output**
3. **Finishing** → **Packing** → **Ex-Factory**

## Technical Recommendations for Laravel Migration

### 1. Database Migration
- Convert MySQL schema to Laravel migrations
- Implement proper foreign key relationships
- Add indexes for performance optimization
- Implement soft deletes where applicable

### 2. Authentication & Authorization
- Implement Laravel's built-in authentication
- Use Spatie Permission package for role-based access
- Implement API authentication for mobile apps

### 3. Form Validation
- Convert PHP validations to Laravel Form Requests
- Implement client-side validation using Laravel's validation rules
- Add CSRF protection

### 4. Code Structure
- Follow Laravel's MVC architecture
- Implement Repository pattern for data access
- Use Laravel's Eloquent ORM for database operations
- Implement proper error handling and logging

### 5. Modern Features to Add
- RESTful API development
- Real-time notifications
- Advanced reporting with charts
- Mobile-responsive design
- Integration capabilities
- Automated testing

## Detailed Form Examples

### Example 1: Order Entry Form Validation Rules

```javascript
// Validation from woven_order_entry.php
if (form_validation('cbo_company_name*cbo_location_name*cbo_buyer_name*txt_style_ref*cbo_product_department*txt_item_catgory*cbo_dealing_merchant*cbo_packing*item_id*tot_smv_qnty','Company Name*Location Name*Buyer Name*Style Ref*Product Department*Item Catagory*Dealing Merchant*Packing*Item Details*SMV')==false)
{
    return;
}
```

**Required Fields**:
- Company Name (Dropdown)
- Location Name (Dropdown)
- Buyer Name (Dropdown)
- Style Reference (Text Input, Max 100 chars)
- Product Department (Dropdown)
- Item Category (Text Input)
- Dealing Merchant (Dropdown)
- Packing (Dropdown)
- Item Details (Complex multi-select)
- SMV (Standard Minute Value - Numeric)

### Example 2: Yarn Receive Form Fields

```javascript
// Validation from yarn_receive.php
if( form_validation('cbo_currency*cbo_source*cbo_yarn_count*cbo_yarn_type*cbo_color*txt_yarn_lot*txt_receive_qty*txt_rate','Currency*Source*Yarn Count*Yarn Type*Color*Yarn Lot*Receive Quantity*Rate')==false )
{
    return;
}
```

**Field Specifications**:
- **Currency**: Dropdown (USD, EUR, BDT, etc.)
- **Source**: Dropdown (Local, Import, etc.)
- **Yarn Count**: Dropdown (10s, 20s, 30s, etc.)
- **Yarn Type**: Dropdown (Cotton, Polyester, Blend, etc.)
- **Color**: Dropdown with color codes
- **Yarn Lot**: Text input (Batch identification)
- **Receive Quantity**: Numeric (with decimal places)
- **Rate**: Numeric (price per unit)

**Additional Fields**:
- **Composition 1**: Dropdown (Cotton, Polyester, etc.)
- **Percentage 1**: Numeric (must total 100%)
- **Composition 2**: Dropdown (optional)
- **Percentage 2**: Numeric (optional)
- **Brand**: Text input
- **No of Bags**: Numeric
- **Cone per Bag**: Numeric
- **Weight per Bag**: Numeric (KG)
- **Weight per Cone**: Numeric (KG)

### Example 3: Production Entry Business Logic

```javascript
// From sewing_input.php
var data="action=save_update_delete&operation="+operation+"&colorIDvalue="+colorIDvalue+get_submitted_data_string('garments_nature*cbo_company_name*cbo_country_name*sewing_production_variable*hidden_po_break_down_id*hidden_colorSizeID*cbo_buyer_name*txt_style_no*cbo_item_name*txt_order_qty*cbo_source*cbo_sewing_company*cbo_location*cbo_floor*cbo_sewing_line*txt_sewing_date*txt_challan*txt_remark*txt_input_qnty*txt_cumul_input_qty*txt_yet_to_input*hidden_break_down_html*txt_mst_id*prod_reso_allo',"../");
```

**Production Tracking Fields**:
- **Garments Nature**: Dropdown (Knit, Woven)
- **Production Variable**: System setting for production control
- **PO Break Down ID**: Hidden field linking to order
- **Color Size ID**: Hidden field for color/size combination
- **Cumulative Input Quantity**: Auto-calculated
- **Yet to Input**: Auto-calculated (Order Qty - Cumulative)
- **Production Resource Allocation**: System flag

## Advanced Features Discovered

### 1. Color Size Breakdown Management
The system includes sophisticated color and size management:
- Dynamic color/size matrix generation
- Quantity allocation per color/size combination
- Automatic total calculations
- Excess cutting percentage calculations

### Example Color/Size Matrix:
```
Order: 1000 pcs
Colors: Red, Blue, Green
Sizes: S, M, L, XL

Matrix:
        S    M    L   XL  Total
Red    50  100  150  100   400
Blue   40   80  120   80   320
Green  30   60   90   60   240
Total 120  240  360  240  1000
```

### 2. SMV (Standard Minute Value) Calculations
- **Sewing SMV**: Time required for sewing operations
- **Cutting SMV**: Time required for cutting operations
- **Efficiency Percentage**: Production efficiency factors
- **CM Cost Calculation**: Based on SMV and efficiency

### 3. Booking System Workflow
1. **Fabric Booking**: Based on consumption from pre-cost
2. **Trims Booking**: Accessories and trims requirements
3. **Service Booking**: External services (AOP, Embroidery, etc.)
4. **Sample Booking**: Sample development requirements

### 4. Inventory Control Features
- **Auto Lot Management**: Automatic lot number generation
- **FIFO/LIFO**: First-in-first-out inventory management
- **Reorder Level**: Automatic reorder alerts
- **Physical Stock**: Stock verification and adjustment
- **Transfer Management**: Inter-store transfers

### 5. Production Planning Features
- **Capacity Planning**: Machine and line capacity management
- **Resource Allocation**: Manpower and machine allocation
- **TNA (Time and Action)**: Timeline management
- **Critical Path**: Production bottleneck identification

## Database Relationships

### Core Entity Relationships:
```
Company (1) → (N) Buyer
Company (1) → (N) Supplier
Company (1) → (N) Location
Buyer (1) → (N) Orders
Order (1) → (N) Order Details (PO)
Order (1) → (N) Color Size Breakdown
Order (1) → (1) Pre-cost
Pre-cost (1) → (N) Fabric Booking
Pre-cost (1) → (N) Trims Booking
Order (1) → (N) Production Entries
```

### Inventory Relationships:
```
Item Category (1) → (N) Item Group
Item Group (1) → (N) Items
Supplier (1) → (N) Purchase Orders
Purchase Order (1) → (N) Receive Entries
Item (1) → (N) Stock Transactions
Store (1) → (N) Stock Transactions
```

## File Upload Management

The system includes comprehensive file upload capabilities:
- **Order Attachments**: Technical packs, sketches, samples
- **Booking Attachments**: Fabric swatches, trim samples
- **Production Attachments**: Quality reports, inspection reports
- **User Photos**: Profile pictures and signatures

**Upload Locations**:
- `/file_upload/` - Main upload directory
- Organized by module and record ID
- Support for multiple file formats (JPG, PNG, PDF, DOC, XLS)

## Reporting Capabilities

### 1. Management Reports
- **Order Status Report**: Order progress tracking
- **Production Report**: Daily/weekly production summary
- **Inventory Report**: Stock status and movement
- **Financial Report**: Cost analysis and profitability

### 2. Operational Reports
- **Cutting Report**: Cutting plan and actual
- **Sewing Report**: Line-wise production
- **Quality Report**: Defect analysis
- **Shipment Report**: Export documentation

## Security Features

### 1. User Access Control
- **Multi-level User Hierarchy**: Admin, Manager, Operator
- **Module-wise Access**: Granular permission control
- **IP-based Restrictions**: Network security
- **Session Management**: Timeout and concurrent login control

### 2. Data Security
- **Password Encryption**: Custom encryption for passwords
- **Audit Trail**: User activity logging
- **Data Backup**: Automated backup system
- **Data Validation**: Server-side and client-side validation

## Integration Points

### 1. External Systems
- **Accounting Software**: Chart of accounts integration
- **Banking**: Payment and LC management
- **Shipping**: Courier and freight management
- **Quality**: Lab test result integration

### 2. Hardware Integration
- **Barcode Scanners**: Inventory and production tracking
- **RFID Systems**: Asset and inventory management
- **Weighing Scales**: Yarn and fabric weight capture
- **Time Attendance**: Production time tracking

## Migration Recommendations

### Phase 1: Core Modules (3-4 months)
1. User Management & Authentication
2. Company & Master Data Setup
3. Order Management (Quotation, Order Entry)
4. Basic Inventory (Yarn, Fabric)

### Phase 2: Production Modules (2-3 months)
1. Production Planning
2. Cutting Operations
3. Sewing Operations
4. Finishing Operations

### Phase 3: Advanced Features (2-3 months)
1. Commercial Module
2. Subcontracting
3. Advanced Reporting
4. Integration APIs

### Phase 4: Optimization (1-2 months)
1. Performance Optimization
2. Mobile App Development
3. Advanced Analytics
4. System Integration

## Conclusion

This garments ERP system is a comprehensive solution covering all aspects of garment manufacturing business. The system includes detailed forms for order management, inventory control, production planning, and execution. The migration to Laravel will modernize the codebase while preserving all existing functionality and business logic.

The system demonstrates mature business process understanding with proper workflow management, user access control, and comprehensive data capture across all business functions.

**Key Strengths**:
- Complete business process coverage
- Detailed form validations
- Comprehensive inventory management
- Production workflow automation
- User access control
- File management system

**Migration Benefits**:
- Modern PHP framework
- Better security features
- API development capabilities
- Mobile-friendly interface
- Better performance
- Easier maintenance and updates
