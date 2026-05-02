<?php session_start();
ob_start();
//CONFIGS
$folder="configs";
foreach (glob("{$folder}/*.config.php") as $filename)
{
    include $filename;
}


//CONTROLLERS

//----Controller
abstract class Controller{
    public $module;
    public $name;
    public function __construct(){
        $this->name=get_class($this);
	}
    public function view($data=NULL){
        global $base_url,$tx;
        $class=isset($_GET["class"])?$_GET["class"]:"home";

        if(isset($_GET["class"])){

                if(isset($_GET["method"])){
                    if($_GET["method"]!=""){
                        $method=$_GET["method"];
                    }else{
                        $method="index";
                    }
                
                }
            
            
                $vars=get_defined_vars();
        
                
                
                $id=isset($_GET["id"])?$_GET["id"]:"";
                //${strtolower($class)} = (object) $data;
                //$bag=$data; 
                
                ${strtolower($class)}= json_decode(json_encode($data),FALSE);
            
            if(isset($this->module)){ 

                if(file_exists("views/pages/$this->module/$class/$method.view.php")){       
                 include_once("views/pages/$this->module/$class/$method.view.php");
                }else{
                  echo "views/pages/$this->module/$class/$method.view.php file not found";
                }
           
              }else{
                if(file_exists("views/pages/$class/$method.view.php")){
                  include_once("views/pages/$class/$method.view.php");
                }else{
                  echo "views/pages/$class/$method.view.php file not found";
                }
            }

       }else{

          if(isset($_GET["unit"])){
             $url=$_GET["unit"];
            include_once("views/pages/$this->module/$class/$url.view.php");
          }else{
            //echo "No file";
            include_once("views/pages/$this->module/home/index.view.php");
          }
       }


   }
}

$folder="controllers";

foreach (glob("{$folder}/*Controller.php") as $filename)
{   
    include_once $filename;
}

$directories = glob($folder.'/*' , GLOB_ONLYDIR);
foreach($directories as $dir){
    foreach (glob("{$dir}/*Controller.php") as $filename)
    {   
        include_once $filename;
    }
}



//LIBRARIES
 $folder="libraries";
 foreach (glob("{$folder}/*.library.php") as $filename)
 {
     require_once $filename;
 }

 $directories = glob($folder.'/*' , GLOB_ONLYDIR);
foreach($directories as $dir){
    foreach (glob("{$dir}/*.library.php") as $filename)
    {   
        include_once $filename;
    }
}




$folder="controllers";

$directories = glob($folder.'/*' , GLOB_ONLYDIR);

foreach($directories as $dir){
    foreach (glob("{$dir}/*Controller.php") as $filename)
    {   
        include_once $filename;
    }
}

foreach (glob("{$folder}/*Controller.php") as $filename)
{   
    include_once $filename;
}


?>

<?php
//HELPERS
 $folder="helpers";
 foreach (glob("{$folder}/*.helper.php") as $filename)
 {
     include $filename;
 }
?>

<?php
//LIBRARIES
 $folder="libraries";
 foreach (glob("{$folder}/*.library.php") as $filename)
 {
     require_once $filename;
 }
?>


<?php
//MODELS
//--------------Model-----------------------//

abstract class ModelBase{
    public $class;
    public $table; 
    public static $tbl;
    
}

 class Model extends ModelBase implements JsonSerializable{
     public $id;
     function __construct(){
      global $tx;
      $this->class=get_called_class();
      $this->id=0;

      if($this->table===null){
        $this->table=self::getTableName();         
      }else{
        $this->table=$tx.$this->table;        
      }

    }
    
    public function __set(string $name, mixed $value): void {
        $this->{$name} = $value;
    }
 
    //abstract function of JsonSerializable
    public function jsonSerialize(){
		return get_object_vars($this);
	}

    public function json(){
		return json_encode($this);
	}

    public static function toSnakeCase($camel){
        return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $camel));
    }

   static function pluralize($word) {
        $lastLetter = strtolower($word[strlen($word) - 1]);    
        if (in_array($lastLetter, ['s', 'x', 'z']) || preg_match('/(sh|ch)$/i', $word)) {
            return $word . 'es';
        } elseif (preg_match('/[^aeiou]y$/i', $word)) {
            return substr($word, 0, -1) . 'ies';
        } else {
            return $word . 's';
        }
    }

    public static function getTableName(){
      global $tx;
         
      $name=self::toSnakeCase(static::class);
      $name=self::pluralize($name);     
      return $tx.strtolower($name);
    }

    public static function getCsvFields(){
        global $db, $tx;
        $table=self::getTableName();     
        $database=DATABASE;  
        $query=$db->query("SELECT GROUP_CONCAT(`COLUMN_NAME`) fields FROM `INFORMATION_SCHEMA`.`COLUMNS` WHERE `TABLE_SCHEMA` = '$database' and `TABLE_NAME`='$table'");
        $result=$query->fetch_object();
        return $result->fields;
    }

    public static function arrayExcept(array $array, array $keysToRemove) {
        return array_filter($array, function($key) use ($keysToRemove) {
            return !in_array($key, $keysToRemove);
        }, ARRAY_FILTER_USE_KEY);
    }

    public static function all($arg=[]){
        global $db, $tx;
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();  
        $fields=self::getCsvFields();
		$result=$db->query("select $fields from $table");
		$data=[];
		while($row=$result->fetch_object()){
			$data[]=$row;
		}
		return $data;
	}  

    public function save(){
		global $db,$tx;
        
        $vars=get_object_vars($this);        
        $vars = self::arrayExcept($vars,["table","class"]);
        // Keys to CSV
        $keysCsv = implode(',', array_keys($vars));
        // Values to CSV
        $valuesCsv = implode(',', array_map(function($value) {
            return "'" . str_replace("'", "\\'", $value) . "'"; // Escape single quotes inside values
        }, array_values($vars)));
       
        $sql="insert into $this->table($keysCsv)values($valuesCsv)";      
	    $db->query($sql);
        $this->id=$db->insert_id;
	    return $db->insert_id;
	}

    public function update(){
		global $db,$tx;
       
        $vars=get_object_vars($this); 
        $vars = self::arrayExcept($vars,["table","class","id"]);

      
        // Build key='value' pairs
        $pairs = array_map(function($key, $value) {
            return $key . "='" . str_replace("'", "\\'", $value) . "'";
        }, array_keys($vars), array_values($vars));
       
       
                // Join them with commas
        $result = implode(',', $pairs);
        
        $sql="update $this->table set $result where id='$this->id'";
        //return $sql;
		$db->query($sql);
	}

    public static function select($arg=["select"=>"id","where"=>null]){
        global $db, $tx;       
        
        if (hasJoin($arg["from"])){
             $arg["from"]=addTablePrefixToJoins($arg["from"], $tx);         
        }else{
             $arg["from"]=addTablePrefixCommaJoins($arg["from"],$tx);
        }

        //print_r($arg["from"]);
       
        $arg["where"]=isset($arg["where"])?" where ".$arg["where"]:"";
        $arg["orderby"]=isset($arg["orderby"])?" order by ".$arg["orderby"]:"";
        $arg["groupby"]=isset($arg["groupby"])?" group by ".$arg["groupby"]:"";
        
       // $query=$db->query("SELECT $columns from $table $where");
        
        $query=$db->query("select {$arg["select"]} from {$arg["from"]} {$arg["where"]} {$arg["groupby"]} {$arg["orderby"]}");
	 
        $data=[];
        while($row=$query->fetch_object()){
            $data[]=$row;
        }
        return $data;
    }
   
    
    public static function delete($id,$arg=[]){
		global $db,$tx;
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
		$db->query("delete from $table where id={$id}");
	}

    public static function pagination($page,$perpage=10,$arg=[]){
		global $db,$tx;
       
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $criteria=isset($arg["criteria"])?$arg["criteria"]:"";
        $fields=self::getCsvFields();

		$top=($page-1)*$perpage;
		$result=$db->query("select $fields from $table $criteria limit $top,$perpage");
		$data=[];
		while($product=$result->fetch_object()){
			$data[]=$product;
		}
		return $data;
	}

    public static function count($arg=[]){
		global $db,$tx;
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $criteria=isset($arg["criteria"])?$arg["criteria"]:"";
        
        $result =$db->query("select count(*) from $table $criteria");
		list($count)=$result->fetch_row();
		return $count;
	}

	public static function find($id,$arg=[]){
		global $db,$tx;     
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $fields=self::getCsvFields();
        $sql="select $fields from $table where id='$id'";    

		$result =$db->query($sql);
		$row=$result->fetch_object();
		return $row;
	}

    public static function search($search){
        global $db,$tx;
 
        //$field=isset($arg["field"])?$arg["field"]:"name";
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();        

	    $result=$db->query("select * from $table where name like '%$search%'");
		$data=[];
		while($product=$result->fetch_object()){
			$data[]=$product;
		}
		return $data;
    }

    public static function filter1($arg=[]){
		global $db,$tx;
      
      
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $criteria=isset($arg["criteria"])?$arg["criteria"]:"";

        $fields=self::getCsvFields();
		//Update field name after where keyword if don't have name field
		$result=$db->query("select $fields from $table $criteria");
		$data=[];
		while($product=$result->fetch_object()){
			$data[]=$product;
		}
		return $data;
	}



   public static function filter2($arg=[],$search=""){
		global $db,$tx;
        
        $field=isset($arg["field"])?$arg["field"]:"name";
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();     
        $fields=self::getCsvFields();

		//Update field name after where keyword if don't have name field
		$result=$db->query("select $fields from $table where $field like '%$search%'");
		$data=[];
		while($product=$result->fetch_object()){
			$data[]=$product;
		}
		return $data;
	}
   

    public function __call($method, $arguments) {
        if($method == 'filter') {
            if(count($arguments) == 1) {
            return call_user_func_array(array($this,'filter1'), $arguments);
            }
            else if(count($arguments) == 2) {
            return call_user_func_array(array($this,'filter2'), $arguments);
            }
        }
    }  

    public static function __callStatic($method, $arguments) {
        if($method == 'filter') {
            if(count($arguments) == 1) {
            return call_user_func_array(array(static::class,'filter1'), $arguments);
            }
            else if(count($arguments) == 2) {
            return call_user_func_array(array(static::class,'filter2'), $arguments);
            }
        }
    }  

   public static function get_last_id($arg=[]){
		global $db,$tx;        
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
                     
		$result =$db->query("select max(id) last_id from $table");
		$product =$result->fetch_object();
		return $product->last_id;
	}

    static function dropdown($arg=[]){
		global $db,$tx;         
        
        $field=isset($arg["field"])?$arg["field"]:"name";
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $name=isset($arg["name"])?$arg["name"]:strtolower(self::toSnakeCase(static::class))."_id";
        $arg["class"]=isset($arg["class"])?$arg["class"]:"";
		$where=isset($arg["where"])?"where ".$arg["where"]:"";


        $html="<select id='$name' name='$name' class='form-control form-select {$arg["class"]}'>";
       
		 $result =$db->query("select id,$field from $table $where");
		 while($row=$result->fetch_object()){
		 	$html.="<option value ='$row->id'>{$row->id}&nbsp&nbsp{$row->$field}</option>";
		 }
		 $html.="</select>";
		return $html;
       
	}


    public static function manage($arg=[]){
       
        $take = isset($arg["take"])?$arg["take"]:10;
        $page=isset($_GET["page"])?$_GET["page"]:1;

		global $db,$tx,$base_url;       
        $action=isset($arg["action"])?$arg["action"]:true;
        $class_name=strtolower(static::class); 
         $arg["report"]=isset($arg["report"])?1:0;
         
        if(isset($arg["select"])){
                

        if (hasJoin($arg["from"])){
             $arg["from"]=addTablePrefixToJoins($arg["from"], $tx);         
        }else{
             $arg["from"]=addTablePrefixCommaJoins($arg["from"],$tx);
        }

        //print_r($arg["from"]);
       
        $arg["where"]=isset($arg["where"])?" where ".$arg["where"]:"";
        $arg["orderby"]=isset($arg["orderby"])?" order by ".$arg["orderby"]:"";
        $arg["groupby"]=isset($arg["groupby"])?" group by ".$arg["groupby"]:"";
      
		$count_result =$db->query("select count(*) total from {$arg["from"]} {$arg["where"]} {$arg["groupby"]}");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$take);
		$top = ($page - 1)*$take;

		$result=$db->query("select {$arg["select"]} from {$arg["from"]} {$arg["where"]} {$arg["groupby"]} {$arg["orderby"]} limit $top,$take");
	    $fields = $result->fetch_fields();
        
        
        $html="<table class='table'>";
		if($action){            
             $html.="<tr>";            
                foreach($fields as $field){                  
                        $html.="<th>".ucfirst($field->name)."</th>";                    
                }
             
			$html.="<th>Action</th></tr>";

		}else{
			   $html.="<tr>";
          
                    foreach($fields as $field){                       
                            $html.="<th>".ucfirst($field->name)."</th>";                        
                    }
           
			$html.="</tr>";
		}

        
		while($row=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"$class_name/show/$row->id"]);
				if($arg["report"]==0){
                  $action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"$class_name/edit/$row->id"]);
				  $action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"$class_name/confirm/$row->id"]);
                }
                $action_buttons.= "</div></td>";
			}
			$html.="<tr>";
             
                 foreach($fields as $field){
                       
                    if($field->name=="photo" || $field->name=="logo"){
                        $html.="<td><img src='$base_url/img/".$row->{$field->name}."' width='100' /></td>";
                    }else{
                        $html.="<td>".$row->{$field->name}."</td>";
                    }
                    //$html.="<td>".$row->$field."</td>";
                            
                }
             
            $html.=" $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		echo $html;

        }else{

                
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $criteria=isset($arg["criteria"])?$arg["criteria"]:"";
    
      
        $fields=self::getCsvFields();
		$count_result =$db->query("select count(*) total from $table $criteria ");
		list($total_rows)=$count_result->fetch_row();
		$total_pages = ceil($total_rows /$take);
		$top = ($page - 1)*$take;
		$result=$db->query("select $fields from $table $criteria limit $top,$take");
	    $columns=explode(',',$fields);
        
        $html="<table class='table'>";
		if($action){            
             $html.="<tr>";

             if(isset($arg["columns"])){
                foreach($columns as $field){
                    if(in_array($field,$arg["columns"])){
                        $html.="<th>".ucfirst($field)."</th>";
                    }
                }
             }else{
                foreach($columns as $field){                    
                        $html.="<th>".ucfirst($field)."</th>";                    
                }
             }
			$html.="<th>Action</th></tr>";

		}else{
			   $html.="<tr>";
        if(isset($arg["columns"])){
            foreach($columns as $field){
                 if(in_array($field,$arg["columns"])){
                    $html.="<th>".ucfirst($field)."</th>";
                 }
            }
             }else{
                  foreach($columns as $field){
                 
                    $html.="<th>".ucfirst($field)."</th>";
                 
                 }
             }
			$html.="</tr>";
		}
		while($row=$result->fetch_object()){
			$action_buttons = "";
			if($action){
				$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
				$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"$class_name/show/$row->id"]);
				
                if($arg["report"]==0){
                 $action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"$class_name/edit/$row->id"]);
				 $action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"$class_name/confirm/$row->id"]);
                }
                $action_buttons.= "</div></td>";
			}
			$html.="<tr>";
             if(isset($arg["columns"])){
                    foreach($columns as $field){
                        if(in_array($field,$arg["columns"])){
                            if($field=="photo" || $field->name=="logo"){
                                    $html.="<td><img src='$base_url/img/".$row->$field."' width='100' /></td>";
                            }else{
                                $html.="<td>".$row->$field."</td>";
                            }
                        
                        }
                    }
             }else{
                 foreach($columns as $field){
                       
                    if($field=="photo"){
                            $html.="<td><img src='$base_url/img/".$row->$field."' width='100' /></td>";
                    }else{
                        $html.="<td>".$row->$field."</td>";
                    }
                    //$html.="<td>".$row->$field."</td>";
                            
                 }
             }
            $html.=" $action_buttons</tr>";
		}
		$html.="</table>";
		$html.= pagination($page,$total_pages);
		echo $html;

        }
	}
   
    // public static function query($arg=[]){
           
    //     $take = isset($arg["take"])?$arg["take"]:10;
    //     $page=isset($_GET["page"])?$_GET["page"]:1;

	// 	global $db,$tx,$base_url;             
    //     $class_name=strtolower(static::class);
    //     $action=isset($arg["action"])?$arg["action"]:true;

    //     $arg["where"]=isset($arg["where"])?" where ".$arg["where"]:"";
    //     $arg["orderby"]=isset($arg["orderby"])?" order by ".$arg["orderby"]:"";
    //     $arg["groupby"]=isset($arg["groupby"])?" group by ".$arg["groupby"]:"";
      
	// 	$count_result =$db->query("select count(*) total from {$arg["from"]} {$arg["where"]} {$arg["groupby"]}");
	// 	list($total_rows)=$count_result->fetch_row();
	// 	$total_pages = ceil($total_rows /$take);
	// 	$top = ($page - 1)*$take;

	// 	$result=$db->query("select {$arg["select"]} from {$arg["from"]} {$arg["where"]} {$arg["groupby"]} {$arg["orderby"]} limit $top,$take");
	//     $fields = $result->fetch_fields();
        
        
    //     $html="<table class='table'>";
	// 	if($action){            
    //          $html.="<tr>";            
    //             foreach($fields as $field){                  
    //                     $html.="<th>".ucfirst($field->name)."</th>";                    
    //             }
             
	// 		$html.="<th>Action</th></tr>";

	// 	}else{
	// 		   $html.="<tr>";
          
    //                 foreach($fields as $field){                       
    //                         $html.="<th>".ucfirst($field->name)."</th>";                        
    //                 }
           
	// 		$html.="</tr>";
	// 	}

        
	// 	while($row=$result->fetch_object()){
	// 		$action_buttons = "";
	// 		if($action){
	// 			$action_buttons = "<td><div class='btn-group' style='display:flex;'>";
	// 			$action_buttons.= Event::button(["name"=>"show", "value"=>"Show", "class"=>"btn btn-info", "route"=>"$class_name/show/$row->id"]);
	// 			$action_buttons.= Event::button(["name"=>"edit", "value"=>"Edit", "class"=>"btn btn-primary", "route"=>"$class_name/edit/$row->id"]);
	// 			$action_buttons.= Event::button(["name"=>"delete", "value"=>"Delete", "class"=>"btn btn-danger", "route"=>"$class_name/confirm/$row->id"]);
	// 			$action_buttons.= "</div></td>";
	// 		}
	// 		$html.="<tr>";
             
    //              foreach($fields as $field){
                       
    //                 if($field->name=="photo"){
    //                     $html.="<td><img src='$base_url/img/".$row->{$field->name}."' width='100' /></td>";
    //                 }else{
    //                     $html.="<td>".$row->{$field->name}."</td>";
    //                 }
    //                 //$html.="<td>".$row->$field."</td>";
                            
    //             }
             
    //         $html.=" $action_buttons</tr>";
	// 	}
	// 	$html.="</table>";
	// 	$html.= pagination($page,$total_pages);
	// 	echo $html;
    // }

   


    public function __toString(){

        $fields=self::getCsvFields();
        $columns=explode(',',$fields);
        $html="";
        foreach($columns as $field){
            $html.=ucfirst($field).":".$this->$field."<br>";
        }
		return $html;
	}

static function details($id){
		global $db,$tx,$base_url;
        
        $table=isset($arg["table"])?$tx.$arg["table"]:self::getTableName();
        $criteria=isset($arg["criteria"])?$arg["criteria"]:"";
        $action=isset($arg["action"])?$arg["action"]:true;
        $class_name=strtolower(static::class);      
        $fields=self::getCsvFields();

        $result=$db->query("select $fields from $table where id='$id'");
	    $columns=explode(',',$fields);
              
		$row=$result->fetch_object();
		$html="<table class='table'>";
        $html.="<tr><th colspan=\"2\">Details</th></tr>";
        foreach($columns as $field){
		     if($field=="photo"){
		       $html.="<tr><th>".ucfirst($field)."</th><td><img src='$base_url/img/".$row->$field."' width='100' /></td></tr>";
             }else{
                $html.="<tr><th>".ucfirst($field)."</th><td>".$row->$field."</td></tr>";
             }
	    }
		$html.="</table>";
		echo $html;
	}


}

$folder="models";
foreach (glob("{$folder}/*.model.php") as $filename)
{
    require_once $filename;
}

$directories = glob($folder.'/*' , GLOB_ONLYDIR);
foreach($directories as $dir){
    foreach (glob("{$dir}/*.model.php") as $filename)
    {   
        include_once $filename;
    }
}


$folder="services";
foreach (glob("{$folder}/*.service.php") as $filename)
{
    require_once $filename;
}

$directories = glob($folder.'/*' , GLOB_ONLYDIR);
foreach($directories as $dir){
    foreach (glob("{$dir}/*.service.php") as $filename)
    {   
        include_once $filename;
    }
}

abstract class Component{
    public static $name;
    
    public function __construct(){
       
        self::$name=static::class;   
      
	}
    
 static function include($file,$arg=[]){ 
    global $template,$sector,$base_url,$db,$tx;
    
    self::$name=static::class; 
    
      ${strtolower(self::$name)}=json_decode(json_encode($arg),FALSE);
          
      $name=strtolower(self::$name);
      
  
     if(self::$name=="Widget"){
       
        $path="views/components/$template/$name/$sector";       
       include("$path/{$file}.{$name}.php"); 

     }else if (self::$name=="Doc"){

       $path="views/components/$template/$name/$sector";      
       include("$path/{$file}.{$name}.php"); 

     }else{
         $path="views/components/$template/$name"; 
        include("$path/{$file}.{$name}.php"); 
     }
    
       
  }

  static function flle($file,$arg=[]){ 
    global $template,$sector,$base_url;
    
    self::$name=static::class; 
      ${strtolower(self::$name)}=json_decode(json_encode($arg),FALSE);
     
    
      $name=strtolower(self::$name);


      
      $path="views/components/$template/$name"; 
       
      
  
     if(self::$name=="Widget"){
       $path="views/components/$template/$name/$sector"; 
       
       include("$path/{$file}.{$name}.php"); 
     }else if (self::$name=="Doc"){
       $path="views/components/$template/$name/$sector";
      
       include("$path/{$file}.{$name}.php"); 
     }else{
        include("$path/{$file}.{$name}.php"); 
     }
    
       
  }

  static function component($file,$arg=[]){ 
    global $template,$sector,$base_url,$now,$db,$tx,$logo;
    self::$name=static::class; 
      ${strtolower(self::$name)}=json_decode(json_encode($arg),FALSE);
            
      $name=strtolower(self::$name);
      
     if(self::$name=="Widget"){
       $path="views/components/$template/$name/$sector"; 
       
       include("$path/{$file}.{$name}.php"); 
     }else if (self::$name=="Doc"){
       $path="views/components/$template/$name/$sector";      
       include("$path/{$file}.{$name}.php"); 
     }else{
         $path="views/components/$template/$name"; 
        include("$path/{$file}.{$name}.php"); 
     }
    
       
  }

  static function view($file,$arg=[]){ 
    global $template,$sector,$base_url,$now,$db,$tx,$logo;
    self::$name=static::class; 
      ${strtolower(self::$name)}=json_decode(json_encode($arg),FALSE);
            
      $name=strtolower(self::$name);
      
     if(self::$name=="Widget"){
       $path="views/components/$template/$name/$sector"; 
       
       include("$path/{$file}.{$name}.php"); 
     }else if (self::$name=="Doc"){
       $path="views/components/$template/$name/$sector";      
       include("$path/{$file}.{$name}.php"); 
     }else{
         $path="views/components/$template/$name"; 
        include("$path/{$file}.{$name}.php"); 
     }
    
       
  }
}


abstract class Layout{
   // public $name;
    //public static $ext="layout";
    public function __construct(){
       // $this->name=get_class($this); 
	}

    static function include($name,$path=""){
        global $app_name;
        global $base_url;
        global $template;
        global $logo;
        global $version;
        
        if(isset($path)){ 
    
            if(file_exists("views/layouts/$template/$path/{$name}.layout.php")){      
             include_once("views/layouts/$template/$path/{$name}.layout.php");
            }else{
            // include("views/404.php");
            }
    
        }else{
          if(file_exists("views/layouts/$template/{$name}.layout.php")){      
            include_once("views/layouts/$template/{$name}.layout.php");
           }else{
           // include("views/404.php");
           }
    
        }
      }
}


function addTablePrefixCommaJoins(string $sql,string $tx):string{   
      $tables=explode(",",$sql);
        $tables_arr = array_map(function ($value) use ($tx) {
            return $tx . $value;
        }, $tables);
    return implode(",",$tables_arr);
}

function addTablePrefixToJoins(string $sql, string $prefix): string
{
    // Normalize whitespace
    $sql = preg_replace('/\s+/', ' ', trim($sql));

    // Split JOIN clauses (capture JOIN keyword)
    $parts = preg_split(
        '/\s+(inner join|left join|right join|full join)\s+/i',
        $sql,
        -1,
        PREG_SPLIT_DELIM_CAPTURE
    );

    // Handle base table
    $result = '';
    $base = trim($parts[0]);

    // Match: table [AS] alias
    preg_match('/^(\w+)(?:\s+(?:as\s+)?(\w+))?/i', $base, $m);
    $result .= $prefix . $m[1];
    if (!empty($m[2])) {
        $result .= ' AS ' . $m[2];
    }

    // Process JOINs
    for ($i = 1; $i < count($parts); $i += 2) {

        $joinType = strtoupper($parts[$i]);
        $joinPart = $parts[$i + 1];

        // Split ON clause
        [$tableBlock, $onClause] = preg_split('/\s+on\s+/i', $joinPart, 2);

        // Match join table [AS] alias
        preg_match('/^(\w+)(?:\s+(?:as\s+)?(\w+))?/i', trim($tableBlock), $jm);

        $result .= " $joinType {$prefix}{$jm[1]}";
        if (!empty($jm[2])) {
            $result .= ' AS ' . $jm[2];
        }

        $result .= " ON $onClause";
    }

    return $result;
}



function hasJoin(string $sql): bool
{
    return preg_match('/\b(inner|left|right|full)\s+join\b/i', $sql) === 1;
}

?>

