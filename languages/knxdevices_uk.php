<?php

$dictionary = array(
	'KNX_LOADING' => 'Завантаження...',
	'KNX_TAB_DEVICES' => 'Пристрої KNX',
	'KNX_TAB_PROPERTIES' => 'Властивості KNX',
	'KNX_CUSTOM_DEVICE' => 'Довільний пристрій',
	'KNX_SWITCH' => 'Вимикач',
	'KNX_LIGHT_DIMMER' => 'Диммер освітлення',
	'KNX_TEMPERATURE_SENSOR' => 'Датчик температури',
	'KNX_ADDRESS' => 'Адреса',
	'KNX_DATA_TYPE' => 'Тип даних',
	'KNX_READ' => 'Читання',
	'KNX_WRITE' => 'Запис',
	'KNX_LINKED' => 'Пов’язаний об’єкт/властивість/метод',
	'KNX_EIBD_STATUS' => 'Статус EIBD',
	'KNX_ONLINE' => 'У МЕРЕЖІ',
	'KNX_OFFLINE' => 'НЕ В МЕРЕЖІ',
	'KNX_BUS_MONITOR' => 'Монітор шини',
	'KNX_API_HOST' => 'Хост API',
	'KNX_API_PORT' => 'Порт API',
	'KNX_API_ENABLE' => 'Увімкнути API',
	'KNX_LOG_API_OFF' => 'API KNX/EIB вимкнено',
	'KNX_LOG_CONNECT_FAIL' => 'Не вдалося підключитися до API EIB/KNX',
	'KNX_LOG_RUNNING' => 'запущено %s',
	'KNX_LOG_MONITOR_FAIL' => 'Не вдалося запустити моніторинг',
	'KNX_LOG_ERROR' => 'Помилка: %s',
	'KNX_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
	'KNX_LOG_CONNECTING' => 'Підключення',
	'KNX_LOG_CACHE_REFRESH' => 'Оновлення кешу',
	'KNX_LOG_UPDATED' => 'Оновлено: (%s)',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
