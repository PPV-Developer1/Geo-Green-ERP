<?php
include 'inc/config.php';

	$get_authToken = filter_input(INPUT_GET, 'authToken'); 
	$org_authToken = $template['authToken'];

if ( $get_authToken == $template['authToken'])
{
	$get_item = $db->query("SELECT * FROM item Where sales=1");
	$get_item_count = $db->count;
	
	if($get_item_count > 0)
	{
		$count =0;
		$details = null;
		for($i=0;$i<$get_item_count;$i++)
		{
			$item_id  = $get_item[$i]['item_id'];
			
		    $stock_item = $db->query("SELECT * FROM stock_list WHERE item_list_id = '$item_id' AND status=1");
			$stock_item_count = $db->count;
			
			if($stock_item_count>0)
			{
				$details[$count]['item_id'] = $get_item[$i]['item_id'];
				$details[$count]['name']    = $get_item[$i]['name'];
				$details[$count]['sales']    = $get_item[$i]['sales'];
				$count++;
			}
		}
	
		if($get_item_count > 0 )
		{
			$myJSON = json_encode($details);
			echo $myJSON;
		}
		else
		{
			$myObj = (object)array("status"=>"no_data");
			$myJSON = json_encode($myObj);
			echo $myJSON;
		}
	}
}
else
{
	$myObj = (object)array("status"=>"Auth Error");
	$myJSON = json_encode($myObj);
	echo $myJSON;
}
?>