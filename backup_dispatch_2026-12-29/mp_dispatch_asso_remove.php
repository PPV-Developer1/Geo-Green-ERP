<?php
include 'inc/config.php';

$id       = filter_input(INPUT_GET, 'id');
$type     = filter_input(INPUT_GET, 'type');
$delivery = filter_input(INPUT_GET, 'delivery');
$get_authToken = filter_input(INPUT_GET, 'authToken'); 
$org_authToken = $template['authToken'];

if ( $get_authToken == $org_authToken )
{
	
    $data_to_update['status'] = 1;
    $data_to_update['dispatch_id'] = null;
   if($type == "project")
   {
    $db->where('id', $id);
    $query = $db->update('project_association', $data_to_update);
   }
   if($type == "items" && $delivery == "Invoice")
   {
    $db->where('item_list_id', $id);
    $query = $db->update('invoice_item', $data_to_update);
   }
    if($type == "items" && $delivery == "DC")
   {
    $db->where('item_list_id', $id);
    $query = $db->update('dc_item', $data_to_update);
   }
    if($type == "return dc" && $delivery == "DC")
   {
    $db->where('dc_item_id', $id);
    $query = $db->update('dc_return_item', $data_to_update);
   }
	if($query)
    {
        $myObj = (object)array("status"=>"success");
        $myJSON = json_encode($myObj);
        echo $myJSON;
    }
    else
    {
        $myObj = (object)array("status"=>"error");
        $myJSON = json_encode($myObj);
        echo $myJSON;
    }
}
else
{
	$myObj = (object)array("status"=>"Invalid Auth Tocken");
	$myJSON = json_encode($myObj);
	echo $myJSON;
}
?>