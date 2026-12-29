<?php

$dictionary = array(
	'KNX_LOADING' => 'Loading...',
	'KNX_TAB_DEVICES' => 'Knx Devices',
	'KNX_TAB_PROPERTIES' => 'Knx Properties',
	'KNX_CUSTOM_DEVICE' => 'Custom device',
	'KNX_SWITCH' => 'Switch',
	'KNX_LIGHT_DIMMER' => 'Light Dimmer',
	'KNX_TEMPERATURE_SENSOR' => 'Temperature sensor',
	'KNX_ADDRESS' => 'Address',
	'KNX_DATA_TYPE' => 'Data type',
	'KNX_READ' => 'Read',
	'KNX_WRITE' => 'Write',
	'KNX_LINKED' => 'Linked object/property/method',
	'KNX_EIBD_STATUS' => 'EIBD status',
	'KNX_ONLINE' => 'ONLINE',
	'KNX_OFFLINE' => 'OFFLINE',
	'KNX_BUS_MONITOR' => 'Bus Monitor',
	'KNX_API_HOST' => 'API Host',
	'KNX_API_PORT' => 'API Port',
	'KNX_API_ENABLE' => 'API Enable',
	'KNX_LOG_API_OFF' => 'KNX/EIB API is turned off',
	'KNX_LOG_CONNECT_FAIL' => 'Cannot connect to EIB/KNX API',
	'KNX_LOG_RUNNING' => 'running %s',
	'KNX_LOG_MONITOR_FAIL' => 'Cannot start monitoring',
	'KNX_LOG_ERROR' => 'Error: %s',
	'KNX_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
	'KNX_LOG_CONNECTING' => 'Connecting',
	'KNX_LOG_CACHE_REFRESH' => 'Cache refresh',
	'KNX_LOG_UPDATED' => 'Updated: (%s)',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
