<?php

class DevEvent
{
	public $_id = 0;
	public $_dev_sn = null;
	public $_event = null;
	public $_time = null;
	public $_logid = null;
	public $_userid = null;
	public $_adminid = null;
	public $_action = null;
	public $_attendstat = null;
	public $_apstat = null;
	public $_jobcode = 0;
	public $_photo = null;

	public static $events = array();
	public static $counter = 0;
	public static $delete_pos = 0;
    public function __construct($dev_sn, $event, $time, $logid, $userid, $adminid, $action, $stat, $apstat, $jobcode, $photo)
    {
		if (count(static::$events) >= 2000) // Maximum 2000 events stored in server memory
		{
			unset(static::$events[static::$delete_pos]);
			static::$delete_pos++;
		}

        $this->_id = static::$counter;
		static::$counter++;

		$this->_dev_sn = $dev_sn;
		$this->_event = $event;
		$this->_time = $time;
		$this->_logid = $logid;
		$this->_userid = $userid;
		$this->_adminid = $adminid;
		$this->_action = $action;
		$this->_attendstat = $stat;
		$this->_apstat = $apstat;
		$this->_jobcode = $jobcode;
		$this->_photo = $photo;

		static::$events[$this->_id] = $this;
    }

    public function __destruct()
    {
    }

	public static function clear_all()
	{
		static::$counter = 0;
		static::$delete_pos = 0;
		static::$events = array();		
	}

	public function get_string()
	{
		$ret = "[" . $this->_event ."]";
		if ($this->_event == "AdminLog_v2")
		{
			$ret = $ret . " LogID(" .$this->_logid . ")";
			$ret = $ret . ", Time(" .$this->_time . ")";
			$ret = $ret . ", AdminID(" .$this->_adminid . ")";
			$ret = $ret . ", UserID(" .$this->_userid . ")";
			$ret = $ret . ", Action(" .$this->_action . ")";
			$ret = $ret . ", Stat(" .$this->_attendstat . ")";
		}
		else if ($this->_event == "TimeLog_v2")
		{
			$ret = $ret . " LogID(" .$this->_logid . ")";
			$ret = $ret . ", Time(" .$this->_time . ")";
			$ret = $ret . ", UserID(" .$this->_userid . ")";
			$ret = $ret . ", AttendStat(" .$this->_attendstat . ")";
			$ret = $ret . ", Action(" .$this->_action . ")";
			$ret = $ret . ", JobCode(" .$this->_jobcode . ")";
			$ret = $ret . ", Photo(" .$this->_photo . ")";
		}
		else if ($this->_event == "KeepAlive")
		{
			$ret = $ret . " DevTime(" .$this->_time . ")";
		}

		return $ret;
	}
}
