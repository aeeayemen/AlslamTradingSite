<?php 
$grid = new jqgrid($db_conf); 
$opt["caption"] =$DetailPage['Page_name_ar'];
$opt["resizable"] = true;
$opt["autowidth"] = true;
$opt["autoresize"] = false;
$opt["loadtext"] = $langs['GRID_LOADING_TXT'];
$datesxd=date("Y-d");
$reportnamex="Years-Reports-".$datesxd;
$opt["export"] = array("format"=>"pdf", "filename"=>"$reportnamex", "heading"=>"تقرير بقائمة السنوات", "orientation"=>"portrait", "paper"=>"a4");
$opt["export"]["sheetname"] = $reportnamex;
$opt["export"]["range"] = "filtered"; // or "all"
//$opt["export"]["paged"] = "1";
$opt["toolbar"] = "bottom";
$opt["sortorder"] = "ASC"; // ASC or DESC
$opt["rowList"] = array(30,50,100,200,250,'ALL');
$opt["rowNum"] = 20;
$opt["view_options"]["width"] = "500";  // show form navigation
$opt["add_options"]["width"] = "500";  // show form navigation
$opt["edit_options"]["width"] = "500";  // show form navigation
$opt["multiselect"] = false; // allow you to multi-select through checkboxes 
$opt["width"] = "900";
$opt["direction"] = "$lngdir";
$datesxd=date("Y-d");
$opt["form"]["position"] = "center";
//$opt["add_options"]["jqModal"] = true;
//$opt["edit_options"]["jqModal"] = true;
$opt["add_options"]["success_msg"] = "تم اضافة البيانات بنجاح";
$opt["edit_options"]["success_msg"] = "تم تعديل البيانات بنجاح";
$opt["delete_options"]["success_msg"] = "تم حذف البيانات بنجاح";
$grid->set_options($opt);

 

$col = array();
$col["title"] = "رقم الصفحة ";// caption of column
$col["name"] = "Page_id"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["editable"] = false;
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;
$col["align"] = "center";
$col["editoptions"] = array("readonly"=>"readonly");  
$col["width"] = "40";
$col["show"]["edit"] = false;
$col["show"] = array("list"=>true,"edit"=>false,"add"=>false); // only show in listing
$cols[] = $col;
 


$col = array(); 
$col["title"] = "فئة الصفحة "; 
$col["name"] = "Cat_id";  
$col["editable"] = true; 
$col["width"] = "60";
$client_lookup = $grid->get_dropdown_values("select distinct  app_pages_categories.Cat_id as k,  app_pages_categories.Cat_title_ar as v from  app_pages_categories where (Is_Enabled='Yes' OR Is_Enabled='1') ");  
$col["stype"] = "select";
$col["align"] = "center";  
$col["searchoptions"] = array("value" => ":;".$client_lookup); 
$col["edittype"] = "select"; // render as select 
$str = $grid->get_dropdown_values("select distinct  app_pages_categories.Cat_id as k,  app_pages_categories.Cat_title_ar as v from  app_pages_categories where (Is_Enabled='Yes' OR Is_Enabled='1') ");
$col["editoptions"] = array( "value"=>":;".$str);           
$col["editrules"] = array("required"=>true);
$col["formatter"] = "select"; // display label, not value
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role; 
$col["show"]["edit"] = true;
$cols[] = $col;
   

$col = array();
$col["title"] = "اسم الملف"; // caption of column
$col["name"] = "Page_filename"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["width"] = "50";
$col["align"] = "center";
$col["required"] = true;
$col["editrules"] = array("required"=>true);
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;
$col["editable"] = true;
$col["show"] = array("list"=>true,"edit"=>true,"add"=>true); // only show in listing 
$cols[] = $col;

$col = array();
$col["title"] = "اسم الصفحة عربي"; // caption of column
$col["name"] = "Page_name_ar"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["width"] = "50";
$col["align"] = "center";
$col["required"] = true;
$col["editrules"] = array("required"=>true);
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;
$col["editable"] = true;
$col["show"] = array("list"=>true,"edit"=>true,"add"=>true); // only show in listing 
$cols[] = $col;

$col = array();
$col["title"] = "اسم الصفحة - انجليزي"; // caption of column
$col["name"] = "Page_name_en"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["width"] = "50";
$col["align"] = "center";
$col["required"] = true;
$col["editrules"] = array("required"=>true);
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;
$col["editable"] = true;
$col["show"] = array("list"=>true,"edit"=>true,"add"=>true); // only show in listing 
$cols[] = $col;



$col = array();
$col["title"] = " ايقونة الملف"; 
$col["name"] = "menu_icon"; // grid column name, must be exactly same as returned column-name from sql ( 
$col["width"] = "10";
//$col["editrules"] = array("required"=>true); 
$col["editable"] = true;
$col["edittype"] = "text"; // render as file 
$col["required"] = true;
$col["search"] = false;
$col["export"] = false;
$col["sortable"] = false;
$col["hidedlg"] = true;
$col["show"] = array("list"=>false,"edit"=>true,"add"=>true); // only show in add/edit dialog
$cols[] = $col;
 

 







$col = array();
$col["title"] = "ترتيب الصفحة" ;// caption of column
$col["name"] = "Menu_order"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["width"] = "30";
$col["align"] = "center";
$col["editable"] = true;
$col["editrules"] = array("number"=>true);
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;  
$col["show"] = array("list"=>true,"edit"=>true,"add"=>true); // only show in listing
$cols[] = $col;







$col = array();
$col["title"] = "نوع الصفحة"; // caption of column
$col["name"] = "page_type"; // grid column name, must be exactly same as returned column-name from sql (tablefield or field-alias)
$col["editable"] = true;
$col["width"] = "60";
$col["edittype"] = "select";
$col["stype"] = "select";   
$col["editoptions"] = array("value"=>"Admin:Admin;Clients:Clients;Provider:Provider;Marketer:Marketer;Developer:Developer");
$col["searchoptions"]["skipEmpty"]=true ;
$col["editoptions"]["skipEmpty"]=true ;  
$col["searchoptions"] =  array("value"=>"Admin:Admin;Clients:Clients;Provider:Provider;Marketer:Marketer;Developer:Developer");
$col["search"] = $Search_role;
$col["export"] = $Export_role;
$col["sortable"] = $Sortable_role;
$col["align"] = "center";
$col["viewable"] = false;
$col["required"] = true;
//$col["hidedlg"] = true;
$col["show"] = array("list"=>true,"edit"=>true,"add"=>true); // only show in listing
$cols[] = $col;


 
 
 


$grid->set_actions(array(
    "add"=>$Add_role, // allow/disallow add
  "edit"=>$Edit_role, // allow/disallow edit
    "delete"=>$Delet_role, // allow/disallow delete
    "rowactions"=>false, // show/hide row wise edit/del/save option
    "search" => "advance", // show single/multi field search condition (e.g. simple or advance)
         "inlineadd" => false,
          "autofilter" => true,
        "showhidecolumns" => true,  
          "view"=>true,
           //"export_excel"=>$Export_role, // export excel button 
                        "export_pdf"=>$Export_role, // export pdf button 
                        //"export_csv"=>$Export_role, // export csv button 
          "export"=>$Export_role        
)
);

// params are array(<function-name>,<class-object> or <null-if-global-func>,<continue-default-operation>)
// if you pass last argument as true, functions will act as a data filter, and insert/update will be performed by grid
$e["on_data_display"] = array("filter_display", null, true); 
$e["on_insert"] = array("add_data", null, false);
$e["on_update"] = array("update_data", null, true);
$e["on_delete"] = array("delete_data", null, false);
$grid->set_events($e);



function add_data($data)
{
    global $Applogins_cls, $app_func;
    $Page_id = $app_func->GetOrderTable('Page_id', 'app_pages');

    $Cat_id = !empty($data["params"]["Cat_id"]) ? intval($data["params"]["Cat_id"]) : 1;
    $Page_filenamex = addslashes($data["params"]["Page_filename"] ?? '');
    $Page_name_arx = addslashes($data["params"]["Page_name_ar"] ?? '');
    $Page_name_en = addslashes($data["params"]["Page_name_en"] ?? '');
    $menu_icon = addslashes($data["params"]["menu_icon"] ?? 'fa fa-file');
    $Menu_order = !empty($data["params"]["Menu_order"]) ? intval($data["params"]["Menu_order"]) : 1;
    $page_type = addslashes($data["params"]["page_type"] ?? 'Admin');

    $newquerys = "insert into app_pages (`Page_id`, `Cat_id`, `Page_filename`, `Page_name_ar`, `Page_name_en`, `Menu_order`, `menu_icon`, `page_type`) values 
('$Page_id', '$Cat_id', '$Page_filenamex', '$Page_name_arx', '$Page_name_en', '$Menu_order', '$menu_icon', '$page_type')";

    try {
        $result = $app_func->query($newquerys);
        if (!$result) {
            phpgrid_error("Invalid query: " . $app_func->error());
        }
    } catch (\Throwable $e) {
        $errs = $e->getMessage();
        if (check_error($errs, "Page_name_ar_UK")) {
            phpgrid_error("تم اضافةهذا الاسم مسبقاً لايُسمح بالتكرار  تاكد من التسمية عربي ");
        }
        if (check_error($errs, "Page_name_en_UK")) {
            phpgrid_error("تم اضافةهذا الاسم مسبقاً لايُسمح بالتكرار  تاكد من التسمية -انجليزي ");
        }
        if (check_error($errs, "Page_filename")) {
            phpgrid_error("تم اضافة هذه الصفحة مسبقاً لايمسح بالتكرار ");
        }
        phpgrid_error("Invalid query: " . $errs);
    }

    $path = "";
    $section = "";
    $innerContent = "";
    if ($page_type == "Provider") {
        $innerContent = "Content";
        $path = '../Provider/';
        $section = "../Provider/sections/";
    } elseif ($page_type == "Marketer") {
        $innerContent = "Content";
        $path = '../Marketer/';
        $section = "../Marketer/sections/";
    } elseif ($page_type == "Admin") {
        $innerContent = "Content";
        $path = "";
        $section = "Pages/";
    } elseif ($page_type == "Clients") {
        $path = '../Customer/';
        $innerContent = "Content";
        $section = "../Customer/sections/";
    }
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '', $data["params"]["Page_filename"] ?? '');
    if ($safeName !== '') {
        $fileLocationInner = $section . $safeName . $innerContent . ".php";
        $fileLocation = $path . $safeName . ".php";
        $fileInner = @fopen($fileLocationInner, "w");
        if ($fileInner) {
            fwrite($fileInner, "");
            fclose($fileInner);
        }
        $file = @fopen($fileLocation, "w");
        if ($file) {
            $content = '
<div class="page-bar"> 
  <ul class="page-breadcrumb">
    <li>
      <i class="fa fa-home"></i>
      <a class="" href="index.php">لوحة التحكم   :الرئيسية </a>
      <i class="fa fa-angle-left"></i>
<strong>' . htmlspecialchars($data["params"]["Page_name_ar"] ?? '', ENT_QUOTES, 'UTF-8') . '  </strong>
    </li>
    <li>
      <a href="#"></a>
    </li>
  </ul> 
</div> 
';
            fwrite($file, $content);
            fclose($file);
        }
    }
}

//---------------------Edit funcation start here----------------

function update_data($data)
{
    
}

//---------------------filter_display funcation start here----------------
function filter_display($data) 
{ 
    
    foreach($data["params"] as &$d) 
    { 
        
        
         
    } 
} 


//---------------------delete_data funcation start here----------------

function delete_data($data)
{

   global $Applogins_cls,$app_func;
  $city=$data["Page_id"];
  $w = "Page_id = $city";
  $res=$app_func->query("DELETE from app_pages WHERE $w");
      
    if (!$res) {
  $errs=$app_func->error();
    if ($errnos==1451){
    $msg="لايمكن حذف هذا السجل نظراً لوجود بيانات مرتبه به في جداول اخرى";
     phpgrid_error($msg); 
   }else{
    $msg="حدث خطاء غير متوقع رقم الخطاء:".$errnos."  msg".$errs;
   }
   
        }

}

function check_error($err,$searchfor)
{
    $mystring = $err;
$findme   = $searchfor;
$pos = strpos($mystring, $findme);
if ($pos !== false) {
return true;
}else{
   return false; 
}

    
}


$grid->table = "app_pages";
$grid->set_columns($cols);
$out = $grid->render("app_pages");
?>
 