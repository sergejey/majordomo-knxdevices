<?php

$dictionary = array(
	'KNX_LOADING' => 'Загрузка...',
	'KNX_TAB_DEVICES' => 'Устройства KNX',
	'KNX_TAB_PROPERTIES' => 'Свойства KNX',
	'KNX_CUSTOM_DEVICE' => 'Произвольное устройство',
	'KNX_SWITCH' => 'Выключатель',
	'KNX_LIGHT_DIMMER' => 'Диммер освещения',
	'KNX_TEMPERATURE_SENSOR' => 'Датчик температуры',
	'KNX_ADDRESS' => 'Адрес',
	'KNX_DATA_TYPE' => 'Тип данных',
	'KNX_READ' => 'Чтение',
	'KNX_WRITE' => 'Запись',
	'KNX_LINKED' => 'Связанный объект/свойство/метод',
	'KNX_EIBD_STATUS' => 'Статус EIBD',
	'KNX_ONLINE' => 'В СЕТИ',
	'KNX_OFFLINE' => 'НЕ В СЕТИ',
	'KNX_BUS_MONITOR' => 'Монитор шины',
	'KNX_API_HOST' => 'Хост API',
	'KNX_API_PORT' => 'Порт API',
	'KNX_API_ENABLE' => 'Включить API',
	'KNX_LOG_API_OFF' => 'API KNX/EIB отключён',
	'KNX_LOG_CONNECT_FAIL' => 'Не удалось подключиться к API EIB/KNX',
	'KNX_LOG_RUNNING' => 'запущен %s',
	'KNX_LOG_MONITOR_FAIL' => 'Не удалось запустить мониторинг',
	'KNX_LOG_ERROR' => 'Ошибка: %s',
	'KNX_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
	'KNX_LOG_CONNECTING' => 'Подключение',
	'KNX_LOG_CACHE_REFRESH' => 'Обновление кэша',
	'KNX_LOG_UPDATED' => 'Обновлено: (%s)',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
