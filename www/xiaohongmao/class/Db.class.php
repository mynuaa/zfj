<?php
class db {
	public $conn;
	public static $sql;
	public static $instance = null;
	function __construct($dbset) {
		$this->connect($dbset);
		self::$instance = $this;
	}
	public function connect($dbset)
	{
		$this->conn = new mysqli($dbset['host'],$dbset['user'],$dbset['password'],$dbset['database']);
		$this->query('set names utf8');
	}
	public static function getInstance() {
		if (is_null(self::$instance)) {
			self::$instance = new db;
		}
		return self::$instance;
	}
	public function query($s) {
		self::$sql = $s;
		$result = $this->conn->query(self::$sql);
		return $result;
	}
	public function select($table,$condition=array(),$field = array(),$exten=''){
		$where='';
		if(!empty($condition)){
			foreach($condition as $k=>$v){
				$where.="`".$k."`='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		$fieldstr = '';
		if(!empty($field)){
			foreach($field as $k=>$v){
				$fieldstr.= '`'.$v.'`,';
			}
			 $fieldstr = rtrim($fieldstr,',');
		}else{
			$fieldstr = '*';
		}
		self::$sql = "select {$fieldstr} from `{$table}` {$where} {$exten}";
		$result = $this->query(self::$sql);
		if (!$result) return false;
		$resuleRow = array();
		$i = 0;
		while($row=$result->fetch_assoc()){
			foreach($row as $k=>$v){
				$resuleRow[$i][$k] = $v;
			}
			$i++;
		}
		return $resuleRow;
	}
	public function find($table,$condition=array(),$field = array(),$exten=''){
		$result = $this->select( $table,$condition,$field,$exten);
		if( isset( $result[0]))
			return $result[0];
		else
			return $result;
	}
	public function insert($table,$data){
		$values = '';
		$datas = '';
		foreach($data as $k=>$v){
			$values.='`'.$k.'`,';
			$datas.="'$v'".',';
		}
		$values = rtrim($values,',');
		$datas  = rtrim($datas,',');
		self::$sql = "INSERT INTO  `{$table}` ({$values}) VALUES ({$datas})";
		return $this->query(self::$sql);
	}
	public function update($table,$data,$condition=array()){
		$where='';
		if(!empty($condition)){
			foreach($condition as $k=>$v){
				$where.="`".$k."`='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		$updatastr = '';
		if(!empty($data)){
			foreach($data as $k=>$v){
				$updatastr.= "`".$k."`='".$v."',";
			}
			$updatastr = 'set '.rtrim($updatastr,',');
		}
		self::$sql = "update `{$table}` {$updatastr} {$where}";
		return $this->query(self::$sql);
	}
	/**
	 * 删除记录
	 */
	 public function delete($table,$condition){
	 	$where='';
		if(!empty($condition)){
			foreach($condition as $k=>$v){
				$where.=$k."='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		self::$sql = "delete from `{$table}` {$where}";
		return $this->query(self::$sql);
	 }
	// 字符安全过滤方法
	public function escape( $s)
	{
		return $this->conn->real_escape_string($s);
	}
	public static function getLastSql(){
		echo self::$sql;
	}
}
