<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="single_entry_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
<script>
</script>
</head>

<?
}
if ($action=="")
{
	echo "";
}
?>