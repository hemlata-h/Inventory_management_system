<?php
function send_rest($inputdata, $ECHO = 0)
{
	$array = htmlspecialchars_decode_deep2((array) $inputdata);
	$FAST_REST = 1;
	if ($FAST_REST == 1) {
		// call the requested function directly
		$FunctionName = $array['function'];
		if (strpos($array['function'], "/") === false) {
			$FunctionName = "Common/" . $array['function'];
		}
		$FunctionData = explode("/", $FunctionName);
		$class_name = $FunctionData[0];
		$function_name = $FunctionData[1];
		$Obj = new $class_name();
		$result2 = $Obj->$function_name($array);
	} else {
		$data = json_encode($array, true);
		$options = array(
			'http' => array(
				'method' => 'POST',
				'content' => $data,
				'header' => "Content-Type: application/json\r\n" .
					"Accept: application/json\r\n"
			),
			"ssl" => array(
				"verify_peer" => false,
				"verify_peer_name" => false,
			)
		);
		$url = SITE_URL . "/restful/request-handler.php";
		$context = stream_context_create($options);
		if ($ECHO == 1) {
			echo $result = file_get_contents($url, false, $context);
		} else {
			$result = file_get_contents($url, false, $context);
		}
		$result2 = json_decode($result, true);
	}
	$result3 = stripslashes_deep2($result2);
	switch (json_last_error()) {
		case JSON_ERROR_DEPTH:
			echo ' - Maximum stack depth exceeded';
			break;
		case JSON_ERROR_CTRL_CHAR:
			echo ' - Unexpected control character found';
			break;
		case JSON_ERROR_SYNTAX:
			echo ' - Syntax error, malformed JSON';
			break;
	}
	return $result3;
}


function htmlspecialchars_decode_deep2($value)
{
	if (is_array($value)) {
		$value = array_map('htmlspecialchars_decode_deep2', $value);
	} elseif (is_object($value)) {
		$vars = get_object_vars($value);
		foreach ($vars as $key => $data) {
			$value->{$key} = htmlspecialchars_decode_deep2($data);
		}
	} elseif (is_string($value)) {
		$value = stripslashes(htmlspecialchars_decode($value, ENT_QUOTES));
	}
	return $value;
}

function stripslashes_deep2($value)
{
	if (is_array($value)) {
		$value = array_map('stripslashes_deep2', $value);
	} elseif (is_object($value)) {
		$vars = get_object_vars($value);
		foreach ($vars as $key => $data) {
			$value->{$key} = stripslashes_deep2($data);
		}
	} elseif (is_string($value)) {
		$value = sanitize_output($value);
	}
	return $value;
}

function sanitize_output($data)
{
	$data = trim($data);
	$data = htmlspecialchars($data, ENT_QUOTES);
	return $data;
}

?>