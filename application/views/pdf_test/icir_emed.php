<?php ini_set("memory_limit","8192M");?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<HTML>
<HEAD>
<META http-equiv="Content-Type" content="text/html; charset=UTF-8">
<?php $chkdata = $this->session->userdata('user_department');?>
<?php $chkrowDept = $row->department?>
<?php $emedStr = "EMED";?>
<?php $pemuStr = "PEMU";?>
<?php $Header = "";?>
<?php if(strpos($chkdata, $emedStr) !== false && strpos($chkrowDept, $emedStr) !== false):?>
	<TITLE>ICIR EMED</TITLE>
	<?php $Header = "FM-EMED-AWE-005";?>
<?php elseif(strpos($chkdata, $pemuStr) !== false && strpos($chkrowDept, $pemuStr) !== false):?>
	<TITLE>ICIR PEMU</TITLE>
	<?php $Header = "FM-ORD-PEM-001";?>
<?php elseif(strpos($chkrowDept, $pemuStr) !== false):?>
	<TITLE>ICIR PEMU</TITLE>
	<?php $Header = "FM-ORD-PEM-001";?>
<?php elseif(strpos($chkrowDept, $emedStr) !== false):?>
	<TITLE>ICIR EMED</TITLE>
	<?php $Header = "FM-EMED-AWE-005";?>
<?php endif;?>
<META name="generator" content="BCL easyConverter SDK 5.0.252">
<META name="author" content="PlanningMIS">
<META name="title" content="Republic of the Philippines">
<STYLE type="text/css">
body {margin-top: -30px;margin-left: -40px;}

#page_1 {position:relative; overflow: visible;margin: 51px 0px 0px 48px;padding: 0px;border: none;width: 768px;}

#page_1 #p1dimg1 {position:absolute;top:30px;left:12px;z-index:-1;width:679px;height:1081px;}
#page_1 #p1dimg1 #p1img1 {width:679px;height:1081px;}


#page_2 {position:relative; overflow: display;margin: 47px 0px -15px 48px;padding: 0px;border: none;width: 768px;}
#page_2 #id2_1 {border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 768px;overflow: display;}
#page_2 #id2_2 {border:none;margin: 0px 0px 0px 36px;padding: 0px;border:none;width: 732px;overflow: display;}
#page_2 #id2_2 #id2_2_1 {float:left;border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 124px;overflow: display;}
#page_2 #id2_2 #id2_2_2 {float:left;border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 608px;overflow: display;}
#page_2 #id2_3 {border:none;margin: 66px 0px 0px 599px;padding: 0px;border:none;width: 169px;overflow: display;}
#page_2 #p2dimg1 {position:absolute;top:101px;left:29px;z-index:-1;width:662px;height:1003px;}
#page_2 #p2dimg1 #p2img1 {width:662px;height:1003px;}




#page_3 {position:relative; overflow: display;margin: 47px 0px -25px 48px;padding: 0px;border: none;width: 768px;}
#page_3 #id3_1 {border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 768px;overflow: display;}
#page_3 #id3_2 {border:none;margin: 0px 0px 0px 36px;padding: 0px;border:none;width: 732px;overflow: display;}
#page_3 #id3_2 #id3_2_1 {float:left;border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 100px;overflow: display;}
#page_3 #id3_2 #id3_2_2 {float:left;border:none;margin: 0px 0px 0px 24px;padding: 0px;border:none;width: 608px;overflow: display;}
#page_3 #id3_3 {border:none;margin: 2px 0px 0px 36px;padding: 0px;border:none;width: 732px;overflow: display;}
#page_3 #p3dimg1 {position:absolute;top:33px;left:29px;z-index:-1;width:662px;height:1042px;}
#page_3 #p3dimg1 #p3img1 {width:662px;height:1042px;}




#page_4 {position:relative; overflow: display;margin: 100px 0px -30px 48px;padding: 0px;border: none;width: 768px;}
#page_4 #id4_1 {border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 768px;overflow: display;}
#page_4 #id4_1 #id4_1_1 {float:left;border:none;margin: 0px 0px 0px 0px;padding: 0px;border:none;width: 241px;overflow: display;}
#page_4 #id4_1 #id4_1_2 {float:left;border:none;margin: 82px 0px 0px 0px;padding: 0px;border:none;width: 143px;overflow: display;}
#page_4 #id4_1 #id4_1_3 {float:left;border:none;margin: 82px 0px 0px 0px;padding: 0px;border:none;width: 384px;overflow: display;}
#page_4 #id4_2 {border:none;margin: 0px 0px 0px 36px;padding: 0px;border:none;width: 732px;overflow: display;}
#page_4 #p4dimg1 {position:absolute;top:79px;left:66px;z-index:-1;width:310px;height:662px;}
#page_4 #p4dimg1 #p4img1 {width:310px;height:662px;}

#page_4 #p4inl_img1 {position:relative;width:1px;height:15px;}
#page_4 #p4inl_img2 {position:relative;width:1px;height:15px;}

#page_5 {
	position:relative;
	overflow: display;
	margin: 80px 0px -30px 48px;
	padding: 0px;
	border: none;
	width: 700px;
	<?php if(empty($attachments) or $attachments === NULL):?>
		display: none;
	<?php endif;?>
}


.ft0{font: 15px 'Calibri';line-height: 18px;}
.ft1{font: 15px 'Arial';line-height: 17px;}
.ft2{font: 15px 'Arial';line-height: 16px;}
.ft3{font: bold 15px 'Arial';line-height: 18px;}
.ft4{font: bold 17px 'Arial';line-height: 19px;}
.ft5{font: 1px 'Arial';line-height: 15px;}
.ft6{font: bold 12px 'Arial';line-height: 15px;}
.ft7{font: bold 9px 'Arial';line-height: 11px;}
.ft8{font: 12px 'Arial';line-height: 15px;}
.ft9{font: 1px 'Arial';line-height: 1px;}
.ft10{font: 1px 'Arial';line-height: 16px;}
.ft11{font: 14px 'Arial';line-height: 16px;}
.ft12{font: 13px 'Arial';line-height: 16px;}
.ft13{font: 11px 'Arial';background-color: #c0c0c0;line-height: 14px;}
.ft14{font: 1px 'Arial';line-height: 6px;}
.ft15{font: 1px 'Arial';line-height: 5px;}
.ft16{font: 11px 'Arial';line-height: 14px;}
.ft17{font: 1px 'Arial';line-height: 11px;}
.ft18{font: 1px 'Arial';line-height: 7px;}
.ft19{font: 1px 'Arial';line-height: 10px;}
.ft20{font: 15px 'Times New Roman';line-height: 17px;}
.ft21{font: 11px 'Times New Roman';line-height: 17px;}
.ft22{font: 11px 'Arial';line-height: 17px;}
.ft23{font: 15px 'Times New Roman';line-height: 18px;}
.ft24{font: 15px 'Arial';line-height: 18px;}
.ft25{font: 15px 'Arial';margin-left: 22px;line-height: 17px;}
.ft26{font: 15px 'Arial';background-color: #c0c0c0;line-height: 17px;}
.ft27{font: 12px 'Arial';line-height: 12px;}
.ft28{font: 1px 'Arial';line-height: 4px;}
.ft29{font: 12px 'Arial';line-height: 13px;}
.ft30{font: 1px 'Arial';line-height: 3px;}
.ft31{font: 12px 'Arial';line-height: 14px;}
.ft32{font: 1px 'Arial';line-height: 2px;}
.ft33{font: 1px 'Arial';line-height: 13px;}
.ft34{font: 10px 'Arial';background-color: #c0c0c0;line-height: 11px;}
.ft35{font: 13px 'Arial';line-height: 11px;}
.ft36{font: 11px 'Arial';line-height: 11px;}
.ft37{font: 13px 'Arial';line-height: 15px;}
.ft38{font: 12px 'Arial';background-color: #c0c0c0;line-height: 15px;}
.ft39{font: 1px 'Arial';line-height: 8px;}
.ft40{font: 1px 'Arial';line-height: 14px;}
.ft41{font: bold 10px 'Arial';line-height: 12px;}
.ft42{font: 11px 'Arial';line-height: 13px;}
.ft43{font: 9px 'Arial';line-height: 12px;}
.ft44{font: 10px 'Arial';line-height: 13px;}
.ft45{font: 1px 'Arial';line-height: 12px;}
.ft46{font: 12px 'Arial';line-height: 11px;}
.ft47{font: 13px 'Arial';line-height: 14px;}
.ft48{font: 1px 'Arial';line-height: 9px;}
.ft49{font: bold 13px 'Arial';line-height: 15px;}
.ft50{font: bold 15px 'Arial';line-height: 17px;}
.ft51{font: 10px 'Arial';line-height: 12px;}
.ft52{font: 9px 'Arial';line-height: 15px;}
.ft53{font: bold 15px 'Arial';margin-left: 22px;line-height: 17px;}
.ft54{font: italic bold 12px 'Arial';margin-left: 10px;line-height: 15px;}
.ft55{font: italic bold 12px 'Arial';line-height: 15px;}
.ft56{font: bold 11px 'Arial';line-height: 14px;}
.ft57{font: bold 13px 'Arial';line-height: 16px;}
.ft58{font: italic bold 12px 'Arial';margin-left: 6px;line-height: 15px;}
.ft59{font: bold 15px 'Arial';margin-left: 3px;line-height: 17px;}
.ft60{font: bold 15px 'Arial';margin-left: 13px;line-height: 18px;}
.ft61{font: italic 12px 'Arial';line-height: 14px;}
.ft62{font: italic 12px 'Arial';line-height: 15px;}
.ft63{font: italic bold 12px 'Arial';line-height: 13px;}

.p0{text-align: left;margin-top: 0px;margin-bottom: 0px;}
.p1{text-align: left;padding-left: 289px;margin-top: 15px;margin-bottom: 0px;}
.p2{text-align: left;padding-left: 224px;margin-top: 0px;margin-bottom: 0px;}
.p3{text-align: left;padding-left: 203px;margin-top: 0px;margin-bottom: 0px;}
.p4{text-align: left;padding-left: 271px;margin-top: 0px;margin-bottom: 0px;}
.p5{text-align: left;padding-left: 177px;margin-top: 16px;margin-bottom: 0px;}
.p6{text-align: left;padding-left: 187px;margin-top: 0px;margin-bottom: 0px;}
.p7{text-align: left;padding-left: 27px;margin-top: 1px;margin-bottom: 0px;}
.p8{text-align: left;padding-left: 19px;margin-top: 0px;margin-bottom: 0px;}
.p9{text-align: left;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p10{text-align: left;padding-left: 9px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p11{text-align: left;padding-left: 24px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p12{text-align: center;padding-right: 40px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p13{text-align: left;padding-left: 10px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p14{text-align: left;padding-left: 42px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p15{text-align: left;padding-left: 7px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p16{text-align: left;padding-left: 6px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p17{text-align: left;padding-left: 2px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p18{text-align: left;padding-left: 5px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p19{text-align: center;padding-left: 9px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p20{text-align: right;padding-right: 4px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p21{text-align: left;padding-left: 8px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p22{text-align: left;padding-left: 22px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p23{text-align: left;padding-left: 44px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p24{text-align: left;padding-left: 77px;padding-right: 74px;margin-top: 16px;margin-bottom: 0px;}
.p25{text-align: left;padding-left: 77px;margin-top: 17px;margin-bottom: 0px;}
.p26{text-align: left;padding-left: 101px;padding-right: 520px;margin-top: 15px;margin-bottom: 0px;text-indent: -23px;}
.p27{text-align: left;padding-left: 101px;padding-right: 353px;margin-top: 2px;margin-bottom: 0px;}
.p28{text-align: left;padding-left: 101px;margin-top: 0px;margin-bottom: 0px;}
.p29{text-align: left;padding-left: 77px;margin-top: 18px;margin-bottom: 0px;}
.p30{text-align: left;padding-left: 622px;margin-top: 21px;margin-bottom: 0px;}
.p31{text-align: left;padding-left: 7px;margin-top: 32px;margin-bottom: 0px;}
.p32{text-align: left;padding-left: 36px;margin-top: 15px;margin-bottom: 0px;}
.p33{text-align: left;padding-left: 12px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p34{text-align: left;padding-left: 145px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p35{text-align: left;padding-left: 4px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p36{text-align: left;padding-left: 36px;margin-top: 0px;margin-bottom: 0px;}
.p37{text-align: center;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p38{text-align: left;padding-left: 31px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p39{text-align: left;padding-left: 87px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p40{text-align: left;padding-left: 34px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p41{text-align: left;padding-left: 1px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p42{text-align: center;padding-right: 1px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p43{text-align: left;margin-top: 4px;margin-bottom: 0px;}
.p44{text-align: left;padding-right: 468px;margin-top: 11px;margin-bottom: 0px;}
.p45{text-align: left;margin-top: 1px;margin-bottom: 0px;}
.p46{text-align: left;padding-left: 69px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p47{text-align: right;padding-right: 245px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p48{text-align: right;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p49{text-align: left;margin-top: 18px;margin-bottom: 0px;}
.p50{text-align: left;padding-left: 65px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p51{text-align: right;padding-right: 246px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p52{text-align: left;padding-left: 595px;margin-top: 7px;margin-bottom: 0px;}
.p53{text-align: left;padding-left: 36px;margin-top: 48px;margin-bottom: 0px;}
.p54{text-align: left;padding-left: 78px;margin-top: 1px;margin-bottom: 0px;}
.p55{text-align: left;padding-left: 68px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p56{text-align: left;padding-left: 66px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p57{text-align: right;padding-right: 241px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p58{text-align: left;margin-top: 17px;margin-bottom: 0px;}
.p59{text-align: left;padding-left: 60px;margin-top: 16px;margin-bottom: 0px;}
.p60{text-align: left;padding-left: 60px;margin-top: 0px;margin-bottom: 0px;}
.p61{text-align: left;padding-left: 60px;margin-top: 1px;margin-bottom: 0px;}
.p62{text-align: left;padding-left: 24px;margin-top: 0px;margin-bottom: 0px;}
.p63{text-align: left;padding-left: 23px;margin-top: 0px;margin-bottom: 0px;}
.p64{text-align: left;padding-left: 23px;margin-top: 1px;margin-bottom: 0px;}
.p65{text-align: left;padding-left: 3px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p66{text-align: right;padding-right: 229px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p67{text-align: right;padding-right: 27px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p68{text-align: right;padding-right: 33px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p69{text-align: left;padding-left: 83px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p70{text-align: right;padding-right: 247px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p71{text-align: left;padding-left: 77px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}
.p72{text-align: right;padding-right: 97px;margin-top: 0px;margin-bottom: 0px;white-space: nowrap;}

.td0{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 22px;vertical-align: bottom;}
.td1{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 18px;vertical-align: bottom;}
.td2{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 68px;vertical-align: bottom;}
.td3{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 37px;vertical-align: bottom;}
.td4{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 12px;vertical-align: bottom;}
.td5{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 82px;vertical-align: bottom;}
.td6{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 50px;vertical-align: bottom;}
.td7{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 133px;vertical-align: bottom;}
.td8{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 11px;vertical-align: bottom;}
.td9{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 95px;vertical-align: bottom;}
.td10{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 152px;vertical-align: bottom;}
.td11{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 144px;vertical-align: bottom;}
.td12{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 113px;vertical-align: bottom;}
.td13{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 13px;vertical-align: bottom;}
.td14{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td15{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 25px;vertical-align: bottom;}
.td16{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 70px;vertical-align: bottom;}
.td17{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 108px;vertical-align: bottom;}
.td18{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 36px;vertical-align: bottom;}
.td19{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 112px;vertical-align: bottom;}
.td20{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 126px;vertical-align: bottom;}
.td21{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 239px;vertical-align: bottom;}
.td22{padding: 0px;margin: 0px;width: 22px;vertical-align: bottom;}
.td23{padding: 0px;margin: 0px;width: 18px;vertical-align: bottom;}
.td24{padding: 0px;margin: 0px;width: 68px;vertical-align: bottom;}
.td25{padding: 0px;margin: 0px;width: 37px;vertical-align: bottom;}
.td26{padding: 0px;margin: 0px;width: 12px;vertical-align: bottom;}
.td27{padding: 0px;margin: 0px;width: 82px;vertical-align: bottom;}
.td28{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 49px;vertical-align: bottom;}
.td29{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 112px;vertical-align: bottom;}
.td30{padding: 0px;margin: 0px;width: 13px;vertical-align: bottom;}
.td31{padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td32{padding: 0px;margin: 0px;width: 11px;vertical-align: bottom;}
.td33{padding: 0px;margin: 0px;width: 25px;vertical-align: bottom;}
.td34{padding: 0px;margin: 0px;width: 70px;vertical-align: bottom;}
.td35{padding: 0px;margin: 0px;width: 152px;vertical-align: bottom;}
.td36{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 49px;vertical-align: bottom;}
.td37{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 238px;vertical-align: bottom;}
.td38{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 218px;vertical-align: bottom;}
.td39{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 222px;vertical-align: bottom;}
.td40{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 117px;vertical-align: bottom;}
.td41{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 176px;vertical-align: bottom;}
.td42{border-left: #000000 1px solid;border-right: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 20px;vertical-align: bottom;background: #c0c0c0;}
.td43{border-right: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 17px;vertical-align: bottom;background: #c0c0c0;}
.td44{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 198px;vertical-align: bottom;background: #c0c0c0;}
.td45{padding: 0px;margin: 0px;width: 183px;vertical-align: bottom;background: #c0c0c0;}
.td46{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 10px;vertical-align: bottom;background: #c0c0c0;}
.td47{border-right: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 24px;vertical-align: bottom;background: #c0c0c0;}
.td48{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 221px;vertical-align: bottom;background: #c0c0c0;}
.td49{border-left: #000000 1px solid;border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 20px;vertical-align: bottom;background: #c0c0c0;}
.td50{border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 17px;vertical-align: bottom;background: #c0c0c0;}
.td51{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 68px;vertical-align: bottom;background: #c0c0c0;}
.td52{border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 36px;vertical-align: bottom;background: #c0c0c0;}
.td53{border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 11px;vertical-align: bottom;background: #c0c0c0;}
.td54{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 81px;vertical-align: bottom;background: #c0c0c0;}
.td55{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 183px;vertical-align: bottom;background: #c0c0c0;}
.td56{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 10px;vertical-align: bottom;background: #c0c0c0;}
.td57{border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 24px;vertical-align: bottom;background: #c0c0c0;}
.td58{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 70px;vertical-align: bottom;background: #c0c0c0;}
.td59{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 151px;vertical-align: bottom;background: #c0c0c0;}
.td60{border-left: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;}
.td61{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 81px;vertical-align: bottom;}
.td62{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 10px;vertical-align: bottom;}
.td63{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 151px;vertical-align: bottom;}
.td64{border-left: #000000 1px solid;border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 155px;vertical-align: bottom;}
.td65{border-left: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 107px;vertical-align: bottom;}
.td66{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 11px;vertical-align: bottom;}
.td67{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 12px;vertical-align: bottom;}
.td68{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 106px;vertical-align: bottom;}
.td69{padding: 0px;margin: 0px;width: 239px;vertical-align: bottom;}
.td70{padding: 0px;margin: 0px;width: 50px;vertical-align: bottom;}
.td71{padding: 0px;margin: 0px;width: 113px;vertical-align: bottom;}
.td72{padding: 0px;margin: 0px;width: 488px;vertical-align: bottom;}
.td73{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;}
.td74{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 17px;vertical-align: bottom;}
.td75{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 17px;vertical-align: bottom;}
.td76{padding: 0px;margin: 0px;width: 199px;vertical-align: bottom;}
.td77{padding: 0px;margin: 0px;width: 382px;vertical-align: bottom;}
.td78{padding: 0px;margin: 0px;width: 131px;vertical-align: bottom;}
.td79{padding: 0px;margin: 0px;width: 420px;vertical-align: bottom;}
.td80{border-left: #000000 1px solid;border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td81{border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 132px;vertical-align: bottom;background: #c0c0c0;}
.td82{border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 336px;vertical-align: bottom;background: #c0c0c0;}
.td83{border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 92px;vertical-align: bottom;background: #c0c0c0;}
.td84{border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 95px;vertical-align: bottom;background: #c0c0c0;}
.td85{border-left: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td86{padding: 0px;margin: 0px;width: 132px;vertical-align: bottom;}
.td87{padding: 0px;margin: 0px;width: 336px;vertical-align: bottom;}
.td88{padding: 0px;margin: 0px;width: 92px;vertical-align: bottom;}
.td89{padding: 0px;margin: 0px;width: 95px;vertical-align: bottom;}
.td90{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 336px;vertical-align: bottom;}
.td91{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 92px;vertical-align: bottom;}
.td92{border-left: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td93{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 132px;vertical-align: bottom;}
.td94{border-left: #000000 1px solid;border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;}
.td95{border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;}
.td96{border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td97{border-right: #000000 1px solid;border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;background: #000000;}
.td98{border-right: #000000 1px solid;border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;}
.td99{border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;}
.td100{border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 8px;vertical-align: bottom;}
.td101{border-right: #000000 1px solid;border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td102{border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;}
.td103{padding: 0px;margin: 0px;width: 5px;vertical-align: bottom;}
.td104{border-left: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td105{padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;background: #c0c0c0;}
.td106{padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td107{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;background: #c0c0c0;}
.td108{padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;background: #c0c0c0;}
.td109{padding: 0px;margin: 0px;width: 51px;vertical-align: bottom;background: #c0c0c0;}
.td110{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td111{padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;background: #c0c0c0;}
.td112{border-left: #000000 1px solid;border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td113{border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td114{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;background: #000000;}
.td115{border-right: #000000 1px solid;border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;background: #c0c0c0;}
.td116{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td117{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;background: #c0c0c0;}
.td118{border-right: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td119{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td120{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;background: #c0c0c0;}
.td121{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 5px;vertical-align: bottom;}
.td122{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;background: #000000;}
.td123{border-left: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;background: #000000;}
.td124{border-left: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td125{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;background: #c0c0c0;}
.td126{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;background: #c0c0c0;}
.td127{border-left: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 4px;vertical-align: bottom;background: #000000;}
.td128{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 2px;vertical-align: bottom;}
.td129{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 273px;vertical-align: bottom;}
.td130{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;}
.td131{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 8px;vertical-align: bottom;}
.td132{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;}
.td133{padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;}
.td134{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;}
.td135{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;}
.td136{padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;}
.td137{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td138{padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;}
.td139{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;}
.td140{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;}
.td141{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 193px;vertical-align: bottom;}
.td142{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;}
.td143{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 118px;vertical-align: bottom;}
.td144{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 35px;vertical-align: bottom;}
.td145{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 392px;vertical-align: bottom;}
.td146{padding: 0px;margin: 0px;width: 28px;vertical-align: bottom;}
.td147{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 28px;vertical-align: bottom;}
.td148{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 28px;vertical-align: bottom;}
.td149{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 233px;vertical-align: bottom;}
.td150{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 194px;vertical-align: bottom;}
.td151{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 51px;vertical-align: bottom;}
.td152{border-left: #c0c0c0 1px solid;border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td153{border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 110px;vertical-align: bottom;background: #c0c0c0;}
.td154{border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 21px;vertical-align: bottom;background: #c0c0c0;}
.td155{border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 51px;vertical-align: bottom;background: #c0c0c0;}
.td156{border-right: #000000 1px solid;border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 7px;vertical-align: bottom;background: #c0c0c0;}
.td157{border-bottom: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 226px;vertical-align: bottom;background: #c0c0c0;}
.td158{border-left: #c0c0c0 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td159{border-left: #c0c0c0 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 6px;vertical-align: bottom;background: #c0c0c0;}
.td160{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 1px;vertical-align: bottom;background: #c0c0c0;}
.td161{padding: 0px;margin: 0px;width: 341px;vertical-align: bottom;}
.td162{padding: 0px;margin: 0px;width: 8px;vertical-align: bottom;}
.td163{border-left: #000000 1px solid;border-right: #000000 1px solid;border-top: #000000 1px solid;padding: 0px;margin: 0px;width: 123px;vertical-align: bottom;}
.td164{border-right: #000000 1px solid;border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 194px;vertical-align: bottom;}
.td165{border-right: #000000 1px solid;border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 35px;vertical-align: bottom;}
.td166{border-top: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 234px;vertical-align: bottom;}
.td167{border-left: #000000 1px solid;border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 123px;vertical-align: bottom;}
.td168{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 194px;vertical-align: bottom;}
.td169{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 35px;vertical-align: bottom;}
.td170{padding: 0px;margin: 0px;width: 234px;vertical-align: bottom;}
.td171{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 194px;vertical-align: bottom;}
.td172{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 234px;vertical-align: bottom;}
.td173{border-right: #000000 1px solid;padding: 0px;margin: 0px;width: 124px;vertical-align: bottom;}
.td174{border-right: #000000 1px solid;border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 124px;vertical-align: bottom;}
.td175{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 356px;vertical-align: bottom;}
.td176{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 36px;vertical-align: bottom;}
.td177{padding: 0px;margin: 0px;width: 117px;vertical-align: bottom;}
.td178{padding: 0px;margin: 0px;width: 538px;vertical-align: bottom;}
.td179{border-bottom: #000000 1px solid;padding: 0px;margin: 0px;width: 538px;vertical-align: bottom;}
.td180{padding: 0px;margin: 0px;width: 205px;vertical-align: bottom;}
.td181{padding: 0px;margin: 0px;width: 143px;vertical-align: bottom;}
.td182{padding: 0px;margin: 0px;width: 308px;vertical-align: bottom;}
.td183{padding: 0px;margin: 0px;width: 656px;vertical-align: bottom;}
.td184{padding: 0px;margin: 0px;width: 204px;vertical-align: bottom;}
.td185{padding: 0px;margin: 0px;width: 309px;vertical-align: bottom;}
.td186{padding: 0px;margin: 0px;width: 202px;vertical-align: bottom;}
.td187{padding: 0px;margin: 0px;width: 304px;vertical-align: bottom;}
.td188{padding: 0px;margin: 0px;width: 649px;vertical-align: bottom;}
.td189{padding: 0px;margin: 0px;width: 254px;vertical-align: bottom;}
.td190{padding: 0px;margin: 0px;width: 307px;vertical-align: bottom;}

.tr0{height: 15px;}
.tr1{height: 31px;}
.tr2{height: 29px;}
.tr3{height: 16px;}
.tr4{height: 17px;}
.tr5{height: 34px;}
.tr6{height: 18px;}
.tr7{height: 25px;}
.tr8{height: 23px;}
.tr9{height: 33px;}
.tr10{height: 6px;}
.tr11{height: 5px;}
.tr12{height: 11px;}
.tr13{height: 7px;}
.tr14{height: 10px;}
.tr15{height: 19px;}
.tr16{height: 12px;}
.tr17{height: 4px;}
.tr18{height: 13px;}
.tr19{height: 3px;}
.tr20{height: 14px;}
.tr21{height: 2px;}
.tr22{height: 8px;}
.tr23{height: 9px;}
.tr24{height: 48px;}
.tr25{height: 32px;}

.t0{width: 680px;margin-left: 12px;font: 15px 'Arial';}
.t1{width: 662px;margin-left: 29px;font: 12px 'Arial';}
.t2{width: 666px;margin-left: 29px;margin-top: 1px;font: 12px 'Arial';}
.t3{width: 662px;margin-left: 29px;margin-top: 14px;font: 12px 'Arial';}
.t4{width: 655px;font: 12px 'Arial';}
.t5{width: 656px;font: 12px 'Arial';}
.t6{width: 656px;margin-left: 1px;font: 12px 'Arial';}
.t7{width: 649px;margin-left: 3px;font: 12px 'Arial';}
.t8{width: 561px;margin-left: 77px;margin-top: 14px;font: italic 12px 'Arial';}

#page_number3{
	position: absolute;
	right: 20px;
	bottom: 0px;
}
#page_break{
	margin-top: 90px;
}
/* values */

.pd_1586{
	height: 10px;
	width: 10px;
	background-color: black;
	position: absolute;
	top: 190px;
	left: 40px;
	<?php if($row->app_law_PD_1586 !== '1'):?>
		display: none;
	<?php endif;?>
}
.ra_6969{
	height: 10px;
	width: 10px;
	background-color: black;
	position: absolute;
	top: 190px;
	left: 174px;
	<?php if($row->app_law_RA_6969 !== '1'):?>
		display: none;
	<?php endif;?>
}
.ra_8749{
	height: 10px;
	width: 10px;
	background-color: black;
	position: absolute;
	top: 190px;
	left: 309px;
	<?php if($row->app_law_RA_8749 !== '1'):?>
		display: none;
	<?php endif;?>
}
.ra_9275{
	height: 10px;
	width: 10px;
	background-color: black;
	position: absolute;
	top: 190px;
	left: 435px;
	<?php if($row->app_law_RA_9275 !== '1'):?>
		display: none;
	<?php endif;?>
}
.ra_9003{
	height: 10px;
	width: 10px;
	background-color: black;
	position: absolute;
	top: 190px;
	left: 565px;
	<?php if($row->app_law_RA_9003 !== '1'):?>
		display: none;
	<?php endif;?>
}
#emed{
	<?php $emed = $this->session->userdata('user_department');?>
	<?php $emedRow = $row->department;?>
	<?php $emedStr = "EMED";?>
	<?php if(strpos($emedRow, $emedStr) === false):?>
		display: none;
	<?php endif;?>
}
#pemu{
	<?php $pemu = $this->session->userdata('user_department');?>
	<?php $pemuRow = $row->department;?>
	<?php $pemuStr = "PEMU";?>
	<?php if(strpos($pemuRow, $pemuStr) === false):?>
		display: none;
	<?php endif;?>
}
#name_est{
	position: absolute;
	top: 195px;
	left: 170px;
}

#icir_address{
	position: absolute;
	top: 225px;
	left: 170px;
}

#psic_code{
	position: absolute;
	top: 255px;
	left: 170px;
}

#coordinates{
	position: absolute;
	top: 255px;
	left: 505px;
}

#nature_business{
	position: absolute;
	top: 285px;
	left: 165px;
}

#year_established{
	position: absolute;
	top: 319px;
	left: 165px;
}

#date_inspect{
	position: absolute;
	top: 319px;
	left: 425px;
}

#op_hours_hour{
	position: absolute;
	top: 355px;
	left: 165px;
}

#op_days_week{
	position: absolute;
	top: 355px;
	left: 400px;
}

#op_days_year{
	position: absolute;
	top: 355px;
	left: 610px;
}

#name_managing_head{
	position: absolute;
	top: 567px;
	left: 185px;
}

#name_pco{
	position: absolute;
	top: 590px;
	left: 185px;
}

#pco_accred{
	position: absolute;
	top: 615px;
	left: 185px;
}

#phone_no{
	position: absolute;
	top: 645px;
	left: 185px;
}

#pco_effect{
	position: absolute;
	top: 615px;
	left: 545px;
}

#email_ad{
	position: absolute;
	top: 647px;
	left: 530px;
}
#product_table{
	position: absolute;
	width: 650px;
	height: auto;
	top: 437px;
	left: 35px;
	list-style-type: none;
}
.chk_verify{
	height: 13px;
	width: 13px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 727.9px;
	left: 36.2px;
	<?php if($row->poi_verify_accuracy !== '1'):?>
		display: none;
	<?php endif;?>
}
.chk_determine{
	height: 13px;
	width: 13px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 906.5px;
	left: 36.2px;
	<?php if($row->poi_determine_comp_stat !== '1'):?>
		display: none;
	<?php endif;?>
}
.chk_investigate{
	height: 13px;
	width: 13px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 957.9px;
	left: 36.2px;
	<?php if($row->poi_investigate_comm_comp !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_commit{
	height: 13px;
	width: 13px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 182px;
	left: 36.2px;
	<?php if($row->poi_status_vol_commt !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_others{
	height: 13px;
	width: 13px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 77px;
	left: 36.2px;
	<?php if($row->poi_others !== '1'):?>
		display: none;
	<?php endif;?>
}

#chk_others_name{
	position: absolute;
	bottom: 65px;
	left: 120px;
	<?php if($row->poi_others !== '1'):?>
		display: none;
	<?php endif;?>
}

#chk_verify_others_name{
	position: absolute;
	bottom: 290px;
	left: 170px;
	<?php if($row->poi_verify_others !== '1'):?>
		display: none;
	<?php endif;?>
}

#chk_status_others_name{
	position: absolute;
	bottom: 95px;
	left: 160px;
	<?php if($row->poi_status_others !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_poa{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 409.5px;
	right: 295.5px;
	<?php if($row->poi_verify_pmpin_app !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_dp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 390.5px;
	right: 295.5px;
	<?php if($row->poi_verify_dis_permit !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_pmpin{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 375.6px;
	right: 295.5px;
	<?php if($row->poi_verify_pmpin_app !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_idreg{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 358.5px;
	right: 295.5px;
	<?php if($row->poi_verify_waste_id_reg !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_trans{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 342.5px;
	right: 295.5px;
	<?php if($row->poi_verify_waste_transport_reg !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_tsd{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 324.9px;
	right: 295.5px;
	<?php if($row->poi_verify_waste_tsd_reg !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_verify_others{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 307px;
	right: 295.5px;
	<?php if($row->poi_verify_others !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_commit_industrial{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 169px;
	right: 295.5px;
	<?php if($row->poi_status_industrial_ecowatch !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_commit_pepp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 150.9px;
	right: 295.5px;
	<?php if($row->poi_status_pepp !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_commit_pab{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 134.9px;
	right: 295.5px;
	<?php if($row->poi_status_pab !== '1'):?>
		display: none;
	<?php endif;?>
}

.chk_commit_others{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 115px;
	right: 295.5px;
	<?php if($row->poi_status_others !== '1'):?>
		display: none;
	<?php endif;?>
}
/* values end */
</STYLE>
</HEAD>

<BODY>
<DIV id="page_1">
<DIV id="p1dimg1">
<IMG src="data:image/png;base64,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4+7eytJyNXUUS62924rLO8cbO5fMjH3oHSdec+ntyZ9JUw84/4uPelxhtO3+OxpnzVVOTXleaORZXmjMczLhsb07pupLP3rZ9oV6KQBgkThc1b/ssvpEdUVqH2x0ri93ruotDWwZWXXWUy99wksv3feAdcvSz7/x5AvOuKm15fKOVrEw21NvduR7uoY6h4a3bF2Zjtm/qv6O/jTdqDfa55optc+t69q6cvaK7Vc86yG/vIn+zXPp9Md8adPw2vrarZP1ZqV7abFYKeUTlVYzzztrxb55bnur0NP6m7d9dn/2d4/edIivBgAsBoer+u/758+kwkAqlsbb19RbpcrI1s7ZRq143FW7hs74gw9946fVZi31pvShVz9i7IqnP/LkwUplarp9V3niPrtvGFu3ZN2dVzU92Wy0OlOpr1VoT2Nb3/KKh2y//OX7f/vAiz9wznk/29V8UPletUbHzmZ9pFWfKKfZSj5TaDWbeUfKOue15V0d7Y3pLfXi0tu23f4/QwMn/sYlAODocFiq/97/SD/rOP6aD598/OS12fCelHbO9dXKvcekvG337PS1c6f+7l/tXvHsn93/6R/a9/hL33XS8CWnv/X3C+Xypf29W+qtLTsmN+5fW/+avqy26f9/QnXkP1bn1z7pSWeln+9Ij/7L67rP/fiyJ337qpFjx/qL062JbG/HqnxdW6W7Mj1Svek711523pMf1+guX5smDnw1X54d+GdupjP1zKTi2b/z+H+5aucBFwWAo9LCV39sZuKf37eno144cUX6wRcvfuNLess7NyybW1OujLYKWbN+n1RoT/3fa1uy7sebegae+Il/+s/JlNKezVte8Ywzrr7yScetvqYtn5odu+MAvT75tX//4KP/+vnHD5RTSunW6fTA53/hmz/pafY9fG9roHLCmnrbRKrMLqn0tvY0qzeMnXvKjfmGp/VOzXQP9xVrQ8XVc/Pa/lZxKmv0p2yuUFr9tSu2/PYFAOAoscDX8I/Njk0W+9c+4Ee9q7ePX3bxvv+cTellb/3Sl6551PbRuVTZXGnWK7X+er5tLu9IHe1LeuaO6dz1oiff548vOGZT9dbu7LilbbevbbZ2U0fljtH1nTPpr9/+sy/8147p7pUDzWzbtj2pZ0Vq6015s7u31dxzzZLe7Dv/enE2kdatTFuGt3726x1//pYNfaecMzFygIn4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" id="p1img1"></DIV>
<!-- values -->
<!-- applicable laws -->
<?php if(!empty($row)):?>
	<DIV class="pd_1586"></DIV>
	<DIV class="ra_6969"></DIV>
	<DIV class="ra_8749"></DIV>
	<DIV class="ra_9275"></DIV>
	<DIV class="ra_9003"></DIV>
	<!-- POI -->
	<!-- POI verify-->
	<DIV class="chk_verify"></DIV>
	<DIV class="chk_verify_poa"></DIV>
	<DIV class="chk_verify_dp"></DIV>
	<DIV class="chk_verify_pmpin"></DIV>
	<DIV class="chk_verify_idreg"></DIV>
	<DIV class="chk_verify_trans"></DIV>
	<DIV class="chk_verify_tsd"></DIV>
	<DIV class="chk_verify_others"></DIV>

	<!-- POI determine-->
	<DIV class="chk_determine"></DIV>
	<!-- POI investigate-->
	<DIV class="chk_investigate"></DIV>
	<!-- POI status commit-->
	<DIV class="chk_commit"></DIV>
	<DIV class="chk_commit_industrial"></DIV>
	<DIV class="chk_commit_pepp"></DIV>
	<DIV class="chk_commit_pab"></DIV>
	<DIV class="chk_commit_others"></DIV>

	<!-- POI others-->
	<DIV class="chk_others"></DIV>
<?php endif?>
<?php if(!empty($row)):?>
	<P class="ft1" id="name_est"><?= $row->name?></P>
	<P class="ft1" id="icir_address"><?= $row->barangay?> , <?= $row->municipality?>, <?= $row->province?></P>
	<P class="ft1" id="psic_code"><?= $row->psic_code?></P>
	<P class="ft1" id="coordinates"><?= $row->latitude?> , <?= $row->longitude?></P>
	<P class="ft1" id="nature_business"><?= $row->specific_subtype?></P>
	<P class="ft1" id="year_established"><?= $row->year_stablished?></P>
	<P class="ft1" id="date_inspect"><?= $row->date_inspection?></P>
	<P class="ft1" id="op_hours_hour"><?= $row->operating_hours_hour?></P>
	<P class="ft1" id="op_days_week"><?= $row->operating_days_week?></P>
	<P class="ft1" id="op_days_year"><?= $row->operating_days_year?></P>
	<P class="ft1" id="name_managing_head"><?= $row->name_managing_head?></P>
	<P class="ft1" id="name_pco"><?= $row->name_pco?></P>
	<P class="ft1" id="pco_accred"><?= $row->pco_accreditation_no?></P>
	<P class="ft1" id="phone_no"><?= $row->phone_no?></P>
	<P class="ft1" id="pco_effect"><?= $row->pco_effectivity_date?></P>
	<P class="ft1" id="email_ad"><?= $row->email_address?></P>
	<P class="ft1" id="chk_others_name"><?= $row->poi_others_name?></P>
	<P class="ft1" id="chk_verify_others_name"><?= $row->poi_verify_others_name?></P>
	<P class="ft1" id="chk_status_others_name"><?= $row->poi_status_others_name?></P>
<?php endif?>
<table id="product_table">

	<?php if($products != ""):?>
		<?php foreach($products as $items):?>
			<tr>
				<td class="ft8" style="width: 30.3%;"><?= $items->product_lines?></td>
				<td class="ft8" style="width: 28%">&nbsp;<?= $items->production_rate?></td>
				<td class="ft8" style="width: 33.3%;">&nbsp;<?= $items->actual_production_rate?></td>
			</tr>
		<?php endforeach?>
	<?php endif?>
</table>

<!-- values end -->

<P class="p0 ft0"><NOBR><?= $Header?></NOBR> Rev. 00</P>
<P class="p1 ft1">Republic of the Philippines</P>
<P class="p2 ft2">Department of Environment and Natural Resources</P>
<P class="p3 ft3">ENVIRONMENTAL MANAGEMENT BUREAU - Region III</P>
<P class="p4 ft1">City of San Fernando, Pampanga</P>
<P class="p5 ft1" id="emed">ENVIRONMENTAL MONITORING AND ENFORCEMENT DIVISION</P>
<P class="p5 ft1" id="pemu">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PROVINCIAL ENVIRONMENTAL MANAGEMENT UNIT</P>
<P class="p6 ft4">INTEGRATED COMPLIANCE INSPECTION REPORT</P>
<P class="p7 ft3">1. GENERAL INFORMATION</P>
<P class="p8 ft2">Applicable Environmental Laws: (Pls. check box)</P>
<TABLE cellpadding=0 cellspacing=0 class="t0">
<TR>
	<TD class="tr0 td0"><P class="p9 ft5">&nbsp;</P></TD>
	<TD class="tr0 td1"><P class="p9 ft5">&nbsp;</P></TD>
	<TD class="tr0 td2"><P class="p10 ft6"><NOBR>PD-1586</NOBR></P></TD>
	<TD class="tr0 td3"><P class="p9 ft5">&nbsp;</P></TD>
	<TD class="tr0 td4"><P class="p9 ft5">&nbsp;</P></TD>
	<TD class="tr0 td5"><P class="p11 ft6"><NOBR>RA-6969</NOBR></P></TD>
	<TD class="tr0 td6"><P class="p9 ft5">&nbsp;</P></TD>
	<TD colspan=3 class="tr0 td7"><P class="p12 ft7"><NOBR>RA-8749</NOBR></P></TD>
	<TD class="tr0 td8"><P class="p9 ft5">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td9"><P class="p13 ft6"><NOBR>RA-9275</NOBR></P></TD>
	<TD class="tr0 td10"><P class="p14 ft6"><NOBR>RA-9003</NOBR></P></TD>
</TR>
<TR>
	<TD colspan=4 class="tr1 td11"><P class="p15 ft8">Name of Establishment:</P></TD>
	<TD class="tr1 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr2 td17"><P class="p15 ft1">Address:</P></TD>
	<TD class="tr2 td18"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr2 td17"><P class="p15 ft1">PSIC Code:</P></TD>
	<TD class="tr2 td18"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td19"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=5 class="tr2 td20"><P class="p16 ft1">Coordinates:</P></TD>
	<TD class="tr2 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=6 class="tr2 td21"><P class="p15 ft1">Nature of Business:</P></TD>
	<TD class="tr2 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr2 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td22"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td23"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td24"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td25"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td26"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td27"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td28"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td29"><P class="p16 ft11">Date and time of</P></TD>
	<TD class="tr3 td30"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td31"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td32"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td33"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td34"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td35"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td17"><P class="p15 ft8">Year Established:</P></TD>
	<TD class="tr4 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td36"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td19"><P class="p16 ft1">inspection:</P></TD>
	<TD class="tr4 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=6 class="tr5 td37"><P class="p15 ft12">Operating hours / day: ______________</P></TD>
	<TD colspan=6 class="tr5 td38"><P class="p17 ft8">Operating days / week:____________</P></TD>
	<TD colspan=2 class="tr5 td39"><P class="p18 ft12">Operating days / year:____________</P></TD>
</TR>
<TR>
	<TD class="tr3 td0"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td1"><P class="p9 ft10">&nbsp;</P></TD>
	<TD colspan=3 class="tr3 td40"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td5"><P class="p9 ft10">&nbsp;</P></TD>
	<TD colspan=3 class="tr3 td41"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td8"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p9 ft10">&nbsp;</P></TD>
	<TD colspan=2 class="tr3 td39"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td42"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td43"><P class="p9 ft10">&nbsp;</P></TD>
	<TD colspan=4 class="tr3 td44"><P class="p14 ft2">Product Lines</P></TD>
	<TD colspan=4 class="tr3 td45"><P class="p19 ft13">Production Rate as Declared in</P></TD>
	<TD class="tr3 td46"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td47"><P class="p9 ft10">&nbsp;</P></TD>
	<TD colspan=2 class="tr3 td48"><P class="p18 ft12">Actual Production Rate (Unit / day)</P></TD>
</TR>
<TR>
	<TD class="tr6 td49"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td50"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td51"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td52"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td53"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td54"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=4 class="tr6 td55"><P class="p19 ft8">the ECC (Unit / day)</P></TD>
	<TD class="tr6 td56"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td57"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td58"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td59"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td60"><P class="p20 ft2">1.</P></TD>
	<TD class="tr3 td1"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td2"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td3"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td4"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td61"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td6"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td12"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td62"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td63"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td60"><P class="p20 ft2">2.</P></TD>
	<TD class="tr3 td1"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td2"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td3"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td4"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td61"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td6"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td12"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td62"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td63"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td60"><P class="p20 ft1">3.</P></TD>
	<TD class="tr4 td1"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td2"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td61"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td62"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td60"><P class="p20 ft2">4.</P></TD>
	<TD class="tr3 td1"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td2"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td3"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td4"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td61"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td6"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td12"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td62"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td63"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td60"><P class="p20 ft1">5.</P></TD>
	<TD class="tr4 td1"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td2"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td61"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td62"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td60"><P class="p20 ft2">6.</P></TD>
	<TD class="tr3 td1"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td2"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td3"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td4"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td61"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td6"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td12"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td13"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td62"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td15"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td16"><P class="p9 ft10">&nbsp;</P></TD>
	<TD class="tr3 td63"><P class="p9 ft10">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td60"><P class="p20 ft1">7.</P></TD>
	<TD class="tr4 td1"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td2"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td4"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td61"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td62"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td0"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td1"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=3 class="tr4 td40"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td10"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=5 class="tr7 td64"><P class="p15 ft12">Name of Managing Head:</P></TD>
	<TD class="tr7 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr7 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr8 td65"><P class="p15 ft1">Name of PCO:</P></TD>
	<TD class="tr8 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td66"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td13"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td8"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td15"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td16"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=5 class="tr8 td64"><P class="p15 ft11">PCO Accreditation No.:</P></TD>
	<TD class="tr8 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td67"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr8 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=3 class="tr8 td68"><P class="p9 ft12">Date of Effectivity:</P></TD>
	<TD class="tr8 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr9 td65"><P class="p15 ft12">Phone / Fax No.:</P></TD>
	<TD class="tr9 td3"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td66"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td5"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td6"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td12"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td67"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=3 class="tr9 td68"><P class="p9 ft1">Email Address:</P></TD>
	<TD class="tr9 td63"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=6 class="tr9 td69"><P class="p21 ft3">2. PURPOSE OF INSPECTION</P></TD>
	<TD class="tr9 td70"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td71"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td30"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr9 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr10 td22"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr11 td1"><P class="p9 ft15">&nbsp;</P></TD>
	<TD colspan=11 rowspan=2 class="tr4 td72"><P class="p22 ft12">Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or</P></TD>
	<TD rowspan=2 class="tr4 td35"><P class="p9 ft12"></P></TD>
</TR>
<TR>
	<TD class="tr12 td73"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td74"><P class="p9 ft17">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td73"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr10 td75"><P class="p9 ft14">&nbsp;</P></TD>
	<TD colspan=4 rowspan=2 class="tr4 td76"><P class="p22 ft12">modifications.</P></TD>
	<TD class="tr13 td70"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td71"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td30"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td31"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td32"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td33"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td34"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td35"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr14 td22"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td23"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td70"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td71"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td30"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td31"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td32"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td33"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td34"><P class="p9 ft19">&nbsp;</P></TD>
	<TD class="tr14 td35"><P class="p9 ft19">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=8 class="tr4 td77"><P class="p23 ft1"><SPAN class="ft20">∙ </SPAN>Permit to Operate Air (POA)</P></TD>
	<TD class="tr4 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr6 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td24"><P class="p23 ft20">∙</P></TD>
	<TD colspan=3 class="tr6 td78"><P class="p9 ft20">Discharge Permit (DP)</P></TD>
	<TD class="tr6 td70"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td71"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td30"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr6 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td24"><P class="p23 ft20">∙</P></TD>
	<TD colspan=3 class="tr6 td78"><P class="p9 ft1">PMPIN Application</P></TD>
	<TD class="tr6 td70"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td71"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td30"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr6 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=8 class="tr6 td77"><P class="p23 ft1"><SPAN class="ft20">∙ </SPAN>Hazardous Waste ID Registration</P></TD>
	<TD class="tr6 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=8 class="tr4 td77"><P class="p23 ft1"><SPAN class="ft20">∙ </SPAN>Hazardous Waste Transporter Registration</P></TD>
	<TD class="tr4 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr6 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=8 class="tr6 td77"><P class="p23 ft1"><SPAN class="ft20">∙ </SPAN>Hazardous Waste TSD Registration</P></TD>
	<TD class="tr6 td32"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td33"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td34"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr15 td22"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr15 td23"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr15 td24"><P class="p23 ft20">∙</P></TD>
	<TD colspan=10 class="tr15 td79"><P class="p9 ft1">Others _______________________________________</P></TD>
	<TD class="tr15 td35"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
</TABLE>
<P class="p24 ft20">Determine compliance status with ECC conditions, compliance with comitments made during Technical Conference, permit conditions, and other requirements.</P>
<div style="height: 8px;"></div>
<P class="p25 ft20">Investigate community complaints.</P>
<P class="p25 ft20">Check status of commitment(s)</P>
<P class="p27 ft12">Industrial Ecowatch</P>
<P class="p27 ft12">Philippine Environmental Partnership Program (PEPP)</P>
<P class="p27 ft12">Pollution Adjudication Board (PAB)</P>
<P class="p28 ft12">Others____________________________________</P>
<P class="p29 ft12">Others _____________________________________________________________________________________</P>
<P class="p30 ft8">Page 1 of 4</P>
</DIV>
<DIV id="page_2">
<DIV id="p2dimg1">
<IMG src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAApYAAAPrCAIAAABtW1v2AAAQJElEQVR4nO3YQW6DQBQFwfko97/yZJuNF0QR446rLsATxmqY2Xsv3tjM+I3gv/IH/8nduGVmrtMbAIDfkHAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJweGlmTk8AeEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEg6ZqZ0xsAgNuuvffpDQDAbQ7SASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEg6ZqZ0xsAgNt8hQNAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShANAkoQDQJKEA0CShAMAAMBTZu99egMAcJuDdABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABImrXW3vv0DADghpnxFQ4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAEkSDgBJEg4ASRIOAAAAT5m11t779IzPMjPuOX/iyWfJteCtzIyDdABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJq11t779IzPMjOnJwCQ93V6wIfy2sSfmJnHniXXgrcyMw7SASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBIEnCASBJwgEgScIBAADgKd8b6UDRiJUi9AAAAABJRU5ErkJggg==" id="p2img1"></DIV>
<style>
	#rowpermits_1{
		position: absolute;
		width: 390px;
		top: 108px;
		left: 300px;
	}

	#rowpermits_2{
		position: absolute;
		width: 390px;
		top: 124px;
		left: 300px;
	}

	#rowpermits_3{
		position: absolute;
		width: 390px;
		top: 140px;
		left: 300px;
	}

	#rowpermits_4{
		position: absolute;
		width: 390px;
		top: 160px;
		left: 300px;
	}

	#rowpermits_5{
		position: absolute;
		width: 390px;
		top: 176px;
		left: 300px;
	}

	#rowpermits_6{
		position: absolute;
		width: 390px;
		top: 193px;
		left: 300px;
	}

	#rowpermits_7{
		position: absolute;
		width: 390px;
		top: 215px;
		left: 300px;
	}

	#rowpermits_8{
		position: absolute;
		width: 390px;
		top: 240px;
		left: 300px;
	}

	#rowpermits_9{
		position: absolute;
		width: 390px;
		top: 257px;
		left: 300px;
	}

	#rowpermits_10{
		position: absolute;
		width: 390px;
		top: 278px;
		left: 300px;
	}

	#rowpermits_11{
		position: absolute;
		width: 390px;
		top: 303px;
		left: 300px;
	}

	#rowpermits_12{
		position: absolute;
		width: 390px;
		top: 319px;
		left: 300px;
	}

	#rowpermits_13{
		position: absolute;
		width: 390px;
		top: 345px;
		left: 300px;
	}

	#table_pd1586{
		position: absolute;
		width: 660px;
		height: 170px;
		top: 478px;
		left: 33px;
	}

	#table_ra_6969{
		position: absolute;
		width: 345px;
		height: 358px;
		top: 650px;
		left: 345px;
	}

	#table_ra_8749_1{
		position: absolute;
		width: 345px;
		height: 45px;
		top: 1065px;
		left: 345px;
	}

	#img_container{
		height: 17px;
		width: 17px;
		margin-left: 20%;
	}

</style>
<?php if($permits_icir != ""):?>
	<?php foreach($permits_icir as $items):?>
		<?php if($items->permit_id === '1'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_1">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '2'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_2">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '3'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_3">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '4'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_4">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '5'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_5">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '6'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_6">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '7'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_7">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '8'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_8">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '9'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_9">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '10'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_10">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '11'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_11">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '12'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_12">
		<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php elseif($items->permit_id === '13'):?>
		<table cellpadding=0 cellspacing=0 id="rowpermits_13">
			<td style="width: 200px;"><P class="ft8">
				<?php 
					if($items->permit_name === 'N/A'){
						echo '';
					}else{
						echo $items->permit_name;
					}
				?>
			</P></td>
			<td style="width: 88px;"><P class="ft8">
				<?php 
					if($items->date_issue === '0000-00-00'){
						echo '';
					}else{
						echo $items->date_issue;
					}
				?>
			</P></td>
			<td><P class="ft8">
				<?php 
					if($items->expiry_date === '0000-00-00'){
						echo '';
					}else{
						echo $items->expiry_date;
					}
				?>
			</P></td>
		</table>
		<?php endif;?>
	<?php endforeach;?>
<?php endif?>

<table cellpadding=0 cellspacing=0 id="table_pd1586">
	<?php if($pd_1586 != ""):?>
		<?php foreach($pd_1586 as $items):?>
		<tr style="vertical-align:top">
			<td class="ft42" style="width: 124px; height: 18px"><?= $items['condition_name']?></td>
			<td class="ft42" style="height: 18px; width:198px"><?= $items['requirements_name']?></td>
			<td class="ft42" style="height: 18px; width:32px">
				<?php if($items['compliant'] === '1'):?>
					<img src="assets/images/check.png" id="img_container">
				<?php endif;?>
			</td>
			<td class="ft42" style="height: 18px; width:35px">
				<?php if($items['compliant'] === '2'):?>
					<img src="assets/images/check.png" id="img_container">
				<?php endif;?>
			</td>
			<td class="ft42" style="height: 18px; width:38px">
				<?php if($items['compliant'] === '3'):?>
					<img src="assets/images/check.png" id="img_container">
				<?php endif;?>
			</td>
			<td class="ft42" style="height: 18px;"><?= $items['remarks']?></td>
		</tr>
		<?php endforeach;?>
	<?php endif?>
</table>

<table cellpadding=0 cellspacing=0 id="table_ra_6969">
	<?php if($ra_6969 != ""):?>
		<?php foreach($ra_6969 as $items):?>
			<?php if($items->requirements_id == 6):?>
				<tr>
					<td class="ft42" style="height: 18px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 7):?>
				<tr>
					<td class="ft42" style="height: 18px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 18px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 8):?>
				<tr>
					<td class="ft42" style="height: 25px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 9):?>
				<tr>
					<td class="ft42" style="height: 25px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 25px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 10):?>
				<tr>
					<td class="ft42" style="height: 30px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 11):?>
				<tr>
					<td class="ft42" style="height: 20px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 12):?>
				<tr>
					<td class="ft42" style="height: 20px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 13):?>
				<tr>
					<td class="ft42" style="height: 27px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 14):?>
				<tr>
					<td class="ft42" style="height: 27px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 15):?>
				<tr>
					<td class="ft42" style="height: 20px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 16):?>
				<tr>
					<td class="ft42" style="height: 19px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 19px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 19px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 19px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 17):?>
				<tr>
					<td class="ft42" style="height: 27px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 18):?>
				<tr>
					<td class="ft42" style="height: 27px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 27px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
			<?php if($items->requirements_id == 19):?>
				<tr>
					<td class="ft42" style="height: 30px; width:40px">
						<?php if($items->compliant === '1'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px; width:35px">
						<?php if($items->compliant === '2'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px; width:38px">
						<?php if($items->compliant === '3'):?>
							<img src="assets/images/check.png" id="img_container">
						<?php endif;?>
					</td>
					<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
				</tr>
			<?php endif;?>
		<?php endforeach;?>
	<?php endif?>
</table>
<table cellpadding=0 cellspacing=0 id="table_ra_8749_1">
<?php if($ra_8749 != ""):?>
	<?php foreach($ra_8749 as $items):?>
		<?php if($items->requirements_id == 20):?>
			<tr>
				<td class="ft42" style="height: 18px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 21):?>
			<tr>
				<td class="ft42" style="height: 18px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif?>
</table>
<DIV id="id2_1">
<P class="p0 ft0"><NOBR><?= $Header?></NOBR> Rev. 00</P>
<P class="p31 ft3">3. COMPLIANCE STATUS</P>
<P class="p32 ft1"><SPAN class="ft8">3.1</SPAN><SPAN class="ft25">DENR Permits/Licenses/Clearances</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t1">
<TR>
	<TD class="tr6 td80"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td81"><P class="p33 ft11">Environmental Law</P></TD>
	<TD class="tr6 td82"><P class="p34 ft1">Permits</P></TD>
	<TD class="tr6 td83"><P class="p35 ft26">Date of Issue</P></TD>
	<TD class="tr6 td84"><P class="p33 ft1">Expiry Date</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td86"><P class="p9 ft27">PD 1586</P></TD>
	<TD class="tr16 td87"><P class="p15 ft27">ECC 1</P></TD>
	<TD class="tr16 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td86"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">ECC 2</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td86"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td87"><P class="p15 ft27">ECC 3</P></TD>
	<TD class="tr16 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td93"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft29">RA 6969</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">DENR Registry ID</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td86"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td90"><P class="p15 ft8">SQI Clearance</P></TD>
	<TD class="tr3 td91"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td9"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">CCO Registry</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td86"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td87"><P class="p15 ft27">PCL Compliance</P></TD>
	<TD class="tr16 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td90"><P class="p15 ft8">Certificate</P></TD>
	<TD class="tr0 td91"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td9"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">Importer Clearance No.</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td31"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td86"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr19 td90"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td91"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td9"><P class="p9 ft30">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">Permit to Transport</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td31"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td86"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">Copy of COT issued by</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td93"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td90"><P class="p15 ft31">licensed TSD Facility</P></TD>
	<TD class="tr20 td91"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td9"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft29">RA 8749</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">POA No.</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td93"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td86"><P class="p9 ft27">RA 9275</P></TD>
	<TD class="tr16 td87"><P class="p15 ft27">Discharge Permit No.</P></TD>
	<TD class="tr16 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr16 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td93"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td90"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td91"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td9"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft29">RA 9003</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">With MOA/Agreement for</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td87"><P class="p15 ft29">residuals disposed off to</P></TD>
	<TD class="tr18 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td86"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td87"><P class="p15 ft8">a SLF w/ ECC</P></TD>
	<TD class="tr0 td88"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td89"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
</TABLE>
<P class="p36 ft1" style="margin-top: 4px;"><SPAN class="ft8">3.2</SPAN><SPAN class="ft25">Summary of Compliance</SPAN></P>
<P class="p36 ft1">The table below summarizes the compliance to applicable environmental laws.</P>
<TABLE cellpadding=0 cellspacing=0 class="t2">
<TR>
	<TD class="tr21 td94"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td95"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td96"><P class="p9 ft32">&nbsp;</P></TD>
	<TD rowspan=2 class="tr18 td97"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr21 td98"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td96"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td99"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td100"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td96"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td99"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td100"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td96"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td99"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td101"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td96"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr21 td102"><P class="p9 ft32">&nbsp;</P></TD>
	<TD class="tr19 td103"><P class="p9 ft30">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td104"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td105"><P class="p37 ft34">Applicable Laws and</P></TD>
	<TD class="tr12 td106"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td107"><P class="p38 ft35">Compliance Requirements</P></TD>
	<TD class="tr12 td106"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td108"><P class="p9 ft17">&nbsp;</P></TD>
	<TD colspan=5 class="tr12 td109"><P class="p37 ft36">Compliant</P></TD>
	<TD class="tr12 td108"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td110"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td106"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td111"><P class="p39 ft35">Remarks</P></TD>
	<TD class="tr12 td103"><P class="p9 ft17">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td112"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td105"><P class="p40 ft37">Citations</P></TD>
	<TD class="tr13 td113"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td114"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td115"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td116"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td117"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td118"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td116"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td117"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td118"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td116"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td117"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td119"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td116"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td120"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td121"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td104"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td122"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td107"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p41 ft13">Yes</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p42 ft16">No</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p41 ft38">N/A</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td111"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td123"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr22 td124"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td125"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td114"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td126"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td120"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td127"><P class="p9 ft39">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td92"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=2 class="tr0 td40"><P class="p9 ft7"><NOBR>PD-1586:</NOBR> Environmental</P></TD>
	<TD class="tr0 td128"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=8 class="tr0 td129"><P class="p10 ft6">Compliance Certificate (ECC) Conditionalities</P></TD>
	<TD class="tr0 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td131"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td132"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td139"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td140"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td92"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td139"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td140"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td141"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td132"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr17 td103"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td139"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td140"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td92"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td139"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td140"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td141"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td132"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr17 td103"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td139"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td140"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td92"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td139"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td140"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td141"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td132"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr17 td103"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td139"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td140"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td92"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td139"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td140"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td141"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td132"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr17 td103"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29"></P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=3 class="tr17 td143"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=3 class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=3 class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td92"><P class="p9 ft40">&nbsp;</P></TD>
	<TD colspan=11 class="tr20 td145"><P class="p9 ft41">RA 6969: Toxic Substances and Hazardous and Nuclear Waste Control Act</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td131"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td132"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft42">Priority Chemical List</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">Valid PCL Compliance Certificate</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td85"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td133"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td31"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td134"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr10 td141"><P class="p9 ft14">&nbsp;</P></TD>
	<TD colspan=2 class="tr10 td147"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td142"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td14"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td130"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td142"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td14"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td130"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td142"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td14"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td132"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr13 td103"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">Annual Reporting</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr19 td92"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td139"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td140"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td141"><P class="p9 ft30">&nbsp;</P></TD>
	<TD colspan=2 class="tr19 td147"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td130"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td142"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td14"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr19 td132"><P class="p9 ft30">&nbsp;</P></TD>
	<TD class="tr17 td103"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft43">Chemical Control Order</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft44">Biennial Report for those chemicals that</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td133"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td134"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td141"><P class="p18 ft31">are for issuance of CCO</P></TD>
	<TD colspan=2 class="tr20 td147"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td132"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">CCO Registration</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td92"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td139"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td14"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td140"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td141"><P class="p9 ft17">&nbsp;</P></TD>
	<TD colspan=2 class="tr12 td147"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td142"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td14"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td130"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td142"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td14"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td130"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td142"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td14"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td132"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr16 td103"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29">Importation</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">Valid Small Quantity Importation</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td133"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td134"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td141"><P class="p18 ft31">Clearance</P></TD>
	<TD colspan=2 class="tr20 td147"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td132"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">Valid Importation Clearance</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td133"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td31"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td134"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=2 class="tr17 td147"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td133"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td134"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td135"><P class="p18 ft27">Bill of Lading</P></TD>
	<TD colspan=2 class="tr16 td146"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td138"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td103"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td92"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td139"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td140"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=2 class="tr17 td147"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29">Hazardous Waste</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft29">Registration as Hazardous Waste</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft29">Registered on line?</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td133"><P class="p9 ft8">Generator</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td134"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td141"><P class="p18 ft31">Generator</P></TD>
	<TD colspan=2 class="tr20 td147"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td132"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft43">With temporary Hazwaste storage facility</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft42">Amount of hazwaste generated per quarter:</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td92"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td139"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td140"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td141"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD colspan=2 class="tr20 td148"><P class="p9 ft40">&nbsp;</P></TD>
	<TD colspan=2 class="tr20 td149"><P class="p15 ft16">___________________________________</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft29">Hazardous Waste</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft42">Hazardous waste properly labelled</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD rowspan=2 class="tr4 td133"><P class="p9 ft16">Storage and Labeling</P></TD>
	<TD class="tr11 td31"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td134"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=2 class="tr17 td147"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td134"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td135"><P class="p18 ft27">Valid Permit to Transport</P></TD>
	<TD colspan=2 class="tr16 td146"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td138"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td103"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td85"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td133"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td31"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr11 td134"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td141"><P class="p9 ft28">&nbsp;</P></TD>
	<TD colspan=2 class="tr17 td147"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td130"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td142"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td14"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td132"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr11 td103"><P class="p9 ft15">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td85"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td133"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td134"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td135"><P class="p18 ft42">Valid Registration of Transporters and</P></TD>
	<TD colspan=2 class="tr18 td146"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td136"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td137"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td31"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td138"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td103"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td92"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td139"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td140"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td141"><P class="p18 ft8">Treaters</P></TD>
	<TD colspan=2 class="tr0 td147"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td132"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td85"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td133"><P class="p9 ft27">Waste Transporter;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td134"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td135"><P class="p18 ft27">Compliance with Manifest System</P></TD>
	<TD colspan=2 class="tr16 td146"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td136"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td137"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td31"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td138"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td103"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td85"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td133"><P class="p9 ft8">Waste Transport</P></TD>
	<TD class="tr4 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td134"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td141"><P class="p18 ft8">(Waste Transport Record)</P></TD>
	<TD colspan=2 class="tr3 td147"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td142"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr3 td132"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr12 td85"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td133"><P class="p9 ft46">Record; Waste</P></TD>
	<TD class="tr12 td31"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td134"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td135"><P class="p18 ft46">Valid/completed Certificate of</P></TD>
	<TD colspan=2 class="tr12 td146"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td137"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td31"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td136"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td137"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td31"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td136"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td137"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td31"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td138"><P class="p9 ft17">&nbsp;</P></TD>
	<TD class="tr12 td103"><P class="p9 ft17">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td85"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td133"><P class="p9 ft43">Treatment and Disposal</P></TD>
	<TD class="tr20 td31"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td134"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td135"><P class="p18 ft31">Treatment(COT)</P></TD>
	<TD colspan=2 class="tr20 td146"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td137"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td31"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td136"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td137"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td31"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td136"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td137"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td31"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td138"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td103"><P class="p9 ft40">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td92"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td139"><P class="p9 ft31">Premises</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td140"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td141"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td130"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td142"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td14"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td132"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td139"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td128"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td150"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=5 class="tr4 td151"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td130"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td131"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td14"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td132"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr6 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td152"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td153"><P class="p18 ft13">Applicable Laws and</P></TD>
	<TD class="tr20 td113"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr0 td134"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td115"><P class="p38 ft47">Compliance Requirements</P></TD>
	<TD class="tr20 td113"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td154"><P class="p9 ft40">&nbsp;</P></TD>
	<TD colspan=5 class="tr20 td155"><P class="p41 ft16">Compliant</P></TD>
	<TD class="tr20 td154"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td156"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td113"><P class="p9 ft40">&nbsp;</P></TD>
	<TD class="tr20 td157"><P class="p39 ft47">Remarks</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr10 td152"><P class="p9 ft14">&nbsp;</P></TD>
	<TD rowspan=2 class="tr20 td105"><P class="p37 ft16">Citations</P></TD>
	<TD class="tr10 td113"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr13 td134"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr10 td115"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td116"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td117"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td118"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td116"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td117"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td118"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td116"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td117"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td119"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td116"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr10 td120"><P class="p9 ft14">&nbsp;</P></TD>
	<TD class="tr13 td103"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr13 td158"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td134"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td107"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p41 ft13">Yes</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p42 ft16">No</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD rowspan=2 class="tr0 td117"><P class="p41 ft38">N/A</P></TD>
	<TD class="tr13 td110"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td106"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td111"><P class="p9 ft18">&nbsp;</P></TD>
	<TD class="tr13 td103"><P class="p9 ft18">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr22 td159"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td125"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td160"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td126"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td119"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td116"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr22 td120"><P class="p9 ft39">&nbsp;</P></TD>
	<TD class="tr23 td103"><P class="p9 ft48">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD colspan=6 class="tr0 td161"><P class="p9 ft49">RA 8749: Philippine Clean Air Act</P></TD>
	<TD class="tr0 td162"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td136"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td162"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td136"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td162"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td31"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td138"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td103"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
</TABLE>
</DIV>
<DIV id="id2_2">
<DIV id="id2_2_1">
<P class="p0 ft8">Permit to Operate (Air)</P>
</DIV>
<DIV id="id2_2_2">
<P class="p0 ft8">With valid POA</P>
<P class="p43 ft8">All emission sources is covered by a</P>
</DIV>
</DIV>
<DIV id="id2_3">
<P class="p0 ft8">Page 2 of 4</P>
</DIV>
</DIV>
<DIV id="page_3">
<DIV id="p3dimg1">
<P class="ft8" id="page_number3">Page 3 of 4</P>

<IMG src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAApYAAAQSCAIAAACaYS2pAAARZklEQVR4nO3dwU7rSBBAUdcT///LNQs2TzNohBHYvuScdVBa1Ykv9IKe3T0AgJSZ+XP3GgCAr5BwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEiScABIknAASJJwAEj6MzN3rwEAOM1f4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQJOEAkCThAJAk4QCQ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" id="p3img1"></DIV>

<style>
.chk_fo_hazardous_waste_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 87.5px;
	left: 81.9px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_hazardous_waste !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_hazardous_waste_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 87.5px;
	left: 210px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_hazardous_waste !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_hazardous_waste_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 87.5px;
	left: 355px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_hazardous_waste !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_chemicals_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 152.5px;
	left: 81.9px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_chemicals !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_chemicals_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 152.5px;
	left: 205px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_chemicals !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_chemicals_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 152.5px;
	left: 349.5px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_chemicals !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_impact_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 233.5px;
	left: 81.9px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_impact !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_impact_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 233.5px;
	left: 202px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_impact !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_impact_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 233.5px;
	left: 346px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_impact !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

#table_ra_8749_2{
	position: absolute;
	width: 345px;
	height: auto;
	top: 40px;
	left: 345px;
}

#table_ra_9275{
	position: absolute;
	width: 345px;
	height: auto;
	top: 350px;
	left: 345px;
}

#table_ra_9003{
	position: absolute;
	width: 345px;
	height: auto;
	top: 570px;
	left: 345px;
}

#table_pco_accred{
	position: absolute;
	width: 345px;
	height: auto;
	top: 750px;
	left: 345px;
}

#table_smr{
	position: absolute;
	width: 345px;
	height: auto;
	top: 827px;
	left: 345px;
}
</style>
<?php if(!empty($row)):?>
	<div class="chk_fo_impact_comp"></div>
	<div class="chk_fo_impact_nc"></div>
	<div class="chk_fo_impact_na"></div>

	<div class="chk_fo_chemicals_comp"></div>
	<div class="chk_fo_chemicals_nc"></div>
	<div class="chk_fo_chemicals_na"></div>

	<div class="chk_fo_hazardous_waste_comp"></div>
	<div class="chk_fo_hazardous_waste_nc"></div>
	<div class="chk_fo_hazardous_waste_na"></div>
<?php endif?>

<table cellpadding=0 cellspacing=0 id="table_ra_8749_2">
<?php if(!empty($ra_8749)):?>
	<?php foreach($ra_8749 as $items):?>
		<?php if($items->requirements_id == 22):?>
			<tr>
				<td class="ft42" style="height: 50px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 50px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 50px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 50px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 23):?>
			<tr>
				<td class="ft42" style="height: 20px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 24):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 25):?>
			<tr>
				<td class="ft42" style="height: 40px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 40px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 40px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 40px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 26):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 27):?>
			<tr>
				<td class="ft42" style="height: 45px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 45px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 45px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 45px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 28):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 29):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 30):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif;?>
</table>
<table cellpadding=0 cellspacing=0 id="table_ra_9275">
<?php if(!empty($ra_9275)):?>
	<?php foreach($ra_9275 as $items):?>
		<?php if($items->requirements_id == 31):?>
			<tr>
				<td class="ft42" style="height: 20px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 32):?>
			<tr>
				<td class="ft42" style="height: 26px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 33):?>
			<tr>
				<td class="ft42" style="height: 18px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 18px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 34):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 35):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 36):?>
			<tr>
				<td class="ft42" style="height: 28px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 28px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 37):?>
			<tr>
				<td class="ft42" style="height: 26px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 26px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 38):?>
			<tr>
				<td class="ft42" style="height: 20px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif?>
</table>
<table cellpadding=0 cellspacing=0 id="table_ra_9003">
<?php if(!empty($ra_9003)):?>
	<?php foreach($ra_9003 as $items):?>
		<?php if($items->requirements_id == 39):?>
			<tr>
				<td class="ft42" style="height: 53px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 53px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 53px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 53px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 40):?>
			<tr>
				<td class="ft42" style="height: 38px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 38px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 38px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 38px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 41):?>
			<tr>
				<td class="ft42" style="height: 25px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 25px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 25px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 25px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 42):?>
			<tr>
				<td class="ft42" style="height: 23px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 23px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 23px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 23px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 43):?>
			<tr>
				<td class="ft42" style="height: 20px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 20px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif;?>
</table>
<table cellpadding=0 cellspacing=0 id="table_pco_accred">
<?php if(!empty($pco_accred)):?>
	<?php foreach($pco_accred as $items):?>
		<?php if($items->requirements_id == 44):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 45):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif;?>
</table>
<table cellpadding=0 cellspacing=0 id="table_smr">
<?php if(!empty($smr)):?>
	<?php foreach($smr as $items):?>
		<?php if($items->requirements_id == 46):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
		<?php if($items->requirements_id == 47):?>
			<tr>
				<td class="ft42" style="height: 30px; width:40px">
					<?php if($items->compliant === '1'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:35px">
					<?php if($items->compliant === '2'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px; width:38px">
					<?php if($items->compliant === '3'):?>
						<img src="assets/images/check.png" id="img_container">
					<?php endif;?>
				</td>
				<td class="ft42" style="height: 30px;"><?= $items->remarks?></td>
			</tr>
		<?php endif;?>
	<?php endforeach;?>
<?php endif;?>
</table>
<DIV id="id3_1">
<P class="p0 ft0"><NOBR><?= $Header?></NOBR> Rev. 00</P>
<TABLE cellpadding=0 cellspacing=0 class="t3">
<TR>
	<TD class="tr3 td163"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td164"><P class="p16 ft31">valid POA</P></TD>
	<TD class="tr0 td165"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td165"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td165"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td166"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td167"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft43">POA is displayed in a conspicuous place</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td167"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">near the installation.</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td167"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">All Permit Conditions are complied with</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td173"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td171"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td172"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td173"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td168"><P class="p16 ft27">Wind direction device installed</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td170"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p16 ft8">(if applcable)</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">Plant operational problems lasting for</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">more than 1 hour should be reported to</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p16 ft8">EMB w/in 24 hrs.</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td173"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td168"><P class="p10 ft27">CCTV installed</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td170"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p10 ft8">(for large sources only)</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p10 ft29">CEMS/PEMS installed</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft44">(for petroleum refineries, power/cement</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p16 ft16">plants or sources emitting 750Tons/yr)</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft44">Yearly RATA/ Quarterly CGA conducted</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">(for sources w/CEMS)</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft29">Emission Testing</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">Compliance w/ emission standards?</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p15 ft31">(if applicable)</P></TD>
	<TD class="tr20 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft29">Ambient Testing</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">Compliance w/ ambient air quality</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p15 ft31">(if applicable)</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">standards?</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td175"><P class="p15 ft50">RA 9275: Philippine Clean Water Act</P></TD>
	<TD class="tr4 td176"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td176"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft42">Discharge Permit (DP)</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">With valid Discharge Permit</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td173"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td171"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td172"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td173"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td168"><P class="p16 ft51">Volume of Discharge consistent with DP</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td170"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p16 ft8">issued?</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr16 td173"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td168"><P class="p16 ft43">All permit conditions are complied with?</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td169"><P class="p9 ft45">&nbsp;</P></TD>
	<TD class="tr16 td170"><P class="p9 ft45">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr11 td173"><P class="p9 ft15">&nbsp;</P></TD>
	<TD class="tr17 td171"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td172"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">With working flow metering device</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr0 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">(if applicable)</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">Certificate of septage siphoning hauled</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">by accredited service provider.</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td173"><P class="p15 ft31">Effluent Test Results</P></TD>
	<TD class="tr20 td168"><P class="p16 ft16">In compliance with effluent standards.</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td170"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p15 ft31">(if applicable)</P></TD>
	<TD class="tr20 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft29">Ambient water quality</P></TD>
	<TD class="tr18 td168"><P class="p16 ft42">With ambient water quality monitoring</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p15 ft16">monitoring (if applicable)</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">results.</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft29">Wastewater Charge</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">Payment of Wastewater Charges</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p15 ft16">System (if applicable)</P></TD>
	<TD class="tr20 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td175"><P class="p15 ft50">RA 9003: Ecological Solid Waste Management Act</P></TD>
	<TD class="tr4 td176"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td176"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr4 td172"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft29">Waste Segragation</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">With MRF on site</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p15 ft42">Total amount of solidwaste generated per</P></TD>
</TR>
<TR>
	<TD class="tr20 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td168"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td169"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td170"><P class="p15 ft31">quarter:</P></TD>
</TR>
<TR>
	<TD class="tr0 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p15 ft43">________________________________________</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft43">Segragated solidwaste collected by LGU</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p15 ft29">Amount of recyclables per quarter:</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">or Private Contractor</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr3 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td171"><P class="p16 ft16">Name of PC:__________________</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td172"><P class="p15 ft43">________________________________________</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">With composting facility</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p15 ft29">Amount of compostable per quarter:</P></TD>
</TR>
<TR>
	<TD class="tr20 td174"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p16 ft31">(if applicable)</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p15 ft43">________________________________________</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p15 ft42">Solid Waste Disposal</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">Residuals are disposed to a SLF</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p15 ft42">Amount of residuals generated per quarter:</P></TD>
</TR>
<TR>
	<TD class="tr0 td173"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td171"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td144"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td172"><P class="p15 ft43">________________________________________</P></TD>
</TR>
<TR>
	<TD class="tr18 td173"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td168"><P class="p16 ft29">With MOA/Agreement w/ LGU</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td169"><P class="p9 ft33">&nbsp;</P></TD>
	<TD class="tr18 td170"><P class="p9 ft33">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr17 td174"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td171"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td144"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr17 td172"><P class="p9 ft28">&nbsp;</P></TD>
</TR>
</TABLE>
<P class="p36 ft50">Pollution Control Officer Accreditation</P>
</DIV>
<DIV id="id3_2">
<DIV id="id3_2_1">
<P class="p0 ft52">DAO <NOBR>1992-26</NOBR> or Revised Guidelines on PCO Accreditation</P>
</DIV>
<DIV id="id3_2_2">
<P class="p0 ft8">With valid PCO accreditation certificate</P>
<P class="p44 ft31">Managing head w/ 8 hrs training certification</P>
</DIV>
</DIV>
<DIV id="id3_3">
<P class="p0 ft3">Self Monitoring Report</P>
<TABLE cellpadding=0 cellspacing=0 class="t4">
<TR>
	<TD class="tr18 td177"><P class="p9 ft29">DAO <NOBR>2003-27</NOBR></P></TD>
	<TD class="tr18 td178"><P class="p15 ft29">Complete and timely submission of</P></TD>
</TR>
<TR>
	<TD class="tr20 td177"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr20 td178"><P class="p15 ft31">SMRs (quarterly)</P></TD>
</TR>
<TR>
	<TD class="tr17 td177"><P class="p9 ft28">&nbsp;</P></TD>
	<TD class="tr19 td179"><P class="p9 ft30">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr18 td177"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr18 td178"><P class="p15 ft29">Complete and timely submission of</P></TD>
</TR>
<TR>
	<TD class="tr0 td177"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr0 td178"><P class="p15 ft8">CMRs/CMVRs <NOBR>(semi-annually)</NOBR></P></TD>
</TR>
</TABLE>
<P class="p0 ft50" style="margin-top: 5px;"><SPAN class="ft6">3.3</SPAN><SPAN class="ft53">Summary of Findings and Observations</SPAN></P>
<P class="p45 ft55"><SPAN class="ft6">3.3.1</SPAN><SPAN class="ft54">Environmental Impact Statement System</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t5">
<TR>
	<TD class="tr0 td180"><P class="p46 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td182"><P class="p47 ft43">Not applicable</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p49 ft55"><SPAN class="ft6">3.3.2</SPAN><SPAN class="ft54">Chemicals Management</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t6">
<TR>
	<TD class="tr0 td184"><P class="p50 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td185"><P class="p51 ft43">Not applicable</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft55"><SPAN class="ft6">3.3.3</SPAN><SPAN class="ft54">Hazardous Waste Management</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t5">
<TR>
	<TD class="tr0 td180"><P class="p46 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td182"><P class="p47 ft43">Not applicable</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<br>
</DIV>
</DIV>
<DIV id="page_4">
<div id="page_break"></div>

<DIV id="p4dimg1">
<IMG src="data:image/png;base64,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" id="p4img1"></DIV>
<?php
$inspector1_fullname = '';
$inspector2_fullname = '';
$approval1_fullname = '';
$approval2_fullname = '';
$position1 = '';
$position2 = '';
$inspector1_sign_path = '';
$inspector2_sign_path = '';
$approval1_sign_path = '';
$approval2_sign_path = '';
if(!empty($inspector1)){
	if($inspector1->middlename_initial === NULL){
		$inspector1_fullname = $inspector1->firstname.' '.$inspector1->lastname;

	}else{
		$inspector1_fullname = $inspector1->firstname.' '.$inspector1->middlename_initial.'.'.' '.$inspector1->lastname;
	}
	$inspector1_sign_path = $inspector1->signature;
	$position1 = $inspector1->position_name;
}else{
	$inspector1_sign_path = '';
	$position1 = '';
	$inspector1_fullname = '';
}
if(!empty($inspector2)){
	if($inspector2->middlename_initial === NULL){
		$inspector2_fullname = $inspector2->firstname.' '.$inspector2->lastname;

	}else{
		$inspector2_fullname = $inspector2->firstname.' '.$inspector2->middlename_initial.'.'.' '.$inspector2->lastname;
	}
	$inspector2_sign_path = $inspector2->signature;
	$position2 = $inspector2->position_name;
}else{
	$inspector2_sign_path = '';
	$position2 = '';
	$inspector2_fullname = '';
}

if(!empty($approval1)){
	if($approval1->middlename_initial === NULL){
		$approval1_fullname = $approval1->name_extension.' '.$approval1->firstname.' '.$approval1->lastname;
	}else{
		$approval1_fullname = $approval1->name_extension.' '.$approval1->firstname.' '.$approval1->middlename_initial.'.'.' '.$approval1->lastname;
	}
	$approval1_sign_path = $approval1->signature;
}else{
	$approval1_sign_path = '';
	$approval1_fullname = '';
}

if(!empty($approval2)){
	if($approval2->middlename_initial === NULL){
		$approval2_fullname = $approval2->name_extension.' '.$approval2->firstname.' '.$approval2->lastname;
	}else{
		$approval2_fullname = $approval2->name_extension.' '.$approval1->firstname.' '.$approval2->middlename_initial.'.'.' '.$approval2->lastname;
	}
	$approval2_sign_path = $approval2->signature;
}else{
	$approval2_sign_path = '';
	$approval2_fullname = '';
}
?>
<style>

#approval1_container{
	position: absolute;
	right: 160px;
	bottom: 315px;
}
#approval2_container{
	position: absolute;
	right: 160px;
	bottom: 170px;
}

.chk_fo_commitment_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 331px;
	left: 81px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_commitment !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_commitment_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 331px;
	left: 213px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_commitment !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_commitment_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 331px;
	left: 363px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_commitment !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_solid_waste_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 250px;
	left: 81px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_solid_waste !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_solid_waste_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 250px;
	left: 213px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_solid_waste !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_solid_waste_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 247px;
	left: 361px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_solid_waste !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_water_quality_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 168px;
	left: 80px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_water_quality !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_water_quality_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 168px;
	left: 212px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_water_quality !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_water_quality_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 168px;
	left: 360px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_water_quality !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_air_quality_comp{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 84px;
	left: 81px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_air_quality !== '1'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_air_quality_nc{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 82px;
	left: 210px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_air_quality !== '2'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_fo_air_quality_na{
	height: 10px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	top: 84px;
	left: 361px;
	<?php if(!empty($row)):?>
		<?php if($row->fo_air_quality !== '3'):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_1{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 608px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For confirmatory sampling / further monitoring"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_2{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 591px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For issuance of Temporary/Renewal of Permit to Operate (POA) and/or Renewal of Discharge Permit (DP)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_3{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 574px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For accreditation of Pollution Control Officer (PCO)/Seminar requirement of Managing Head"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_4{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 557px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For submission of Self Monitoring Report (SMR)/Compliance Monitoring Report(CMR)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_5{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 541px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For issuance of Notice of Meeting(NOM)/Technical Conference(TC)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_6{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 524px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For issuance of Notice of Violation (NOV)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_7{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 509px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For issuance of suspension of ECC/5 day CDO"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_8{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 490px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations !== "For endorsement to Pollution Adjudication Board (PAB)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.chk_recom_9{
	height: 9px;
	width: 10px;
	background-color: #000000;
	border-color: 1px black solid;
	position: absolute;
	bottom: 473px;
	left: 69px;
	<?php if(!empty($row)):?>
		<?php if($row->recommendations === "For confirmatory sampling / further monitoring"
			or $row->recommendations === "For issuance of Temporary/Renewal of Permit to Operate (POA) and/or Renewal of Discharge Permit (DP)"
			or $row->recommendations === "For accreditation of Pollution Control Officer (PCO)/Seminar requirement of Managing Head"
			or $row->recommendations === "For submission of Self Monitoring Report (SMR)/Compliance Monitoring Report(CMR)"
			or $row->recommendations === "For issuance of Notice of Meeting(NOM)/Technical Conference(TC)"
			or $row->recommendations === "For issuance of Notice of Violation (NOV)"
			or $row->recommendations === "For issuance of suspension of ECC/5 day CDO"
			or $row->recommendations === "For endorsement to Pollution Adjudication Board (PAB)"):?>
			display: none;
		<?php endif;?>
	<?php endif;?>
}

.other_recom{
	width: 400;
	position: absolute;
	top: 737px;
	left: 67px;
}
#icir_remarks{
	width: 400;
	position: absolute;
	top: 450px;
	left: 67px;
}

#signature1_container{
	width: 250px;
	position: absolute;
	bottom: 350px;
	left: 100px;
	text-align: center;
}

#position1_container{
	width: 250px;
	position: absolute;
	bottom: 290px;
	left: 100px;
	text-align: center;
}

#signature2_container{
	width: 250px;
	position: absolute;
	bottom: 230px;
	left: 100px;
	text-align: center;
}

#position2_container{
	width: 250px;
	position: absolute;
	bottom: 180px;
	left: 100px;
	text-align: center;
}

#inspector1_signContainer{
	position: absolute;
	height: 35px;
	width: auto;
	top: 815px;
	left: 170px;
	<?php if($inspector1_sign_path === '' or $inspector1_sign_path === NULL):?>
		<?php echo "display: none;"?>
	<?php endif;?>
}

#inspect1_sign{
	position: absolute;
	height: 35px;
	width: auto;
}

#inspector2_signContainer{
	position: absolute;
	height: 35px;
	width: auto;
	top: 938px;
	left: 170px;
	<?php if($inspector2_sign_path === '' or $inspector2_sign_path === NULL):?>
		<?php echo "display: none;"?>
	<?php endif;?>
}

#inspect2_sign{
	position: absolute;
	height: 35px;
	width: auto;
}

#approve1_sign{
	position: absolute;
	height: 35px;
	width: auto;
}

#approve2_sign{
	position: absolute;
	height: 35px;
	width: auto;
}

#approve1_signContainer{
	height: 35px;
	width: auto;
	position: absolute;
	right: 300px;
	bottom: 335px;
	<?php if($approval1_sign_path === '' or $approval1_sign_path === NULL):?>
		<?php echo "display: none;"?>
	<?php endif;?>
}

#approve2_signContainer{
	height: 35px;
	width: auto;
	position: absolute;
	right: 300px;
	bottom: 190px;
	<?php if($approval2_sign_path === '' or $approval2_sign_path === NULL):?>
		<?php echo "display: none;"?>
	<?php endif;?>
}

</style>
<?php if(!empty($row)):?>
	<P class="ft8" id="icir_remarks">
		<?php 
			if($row->remarks === '0' or empty($row->remarks)){
				echo "";
			}else{
				echo $row->remarks;
			}
		?>
	</P>
<?php endif?>
<div id="signature1_container" class="ft1"><?= $inspector1_fullname?></div>
<div id="signature2_container" class="ft1"><?= $inspector2_fullname?></div>
<div id="approval1_container" class="ft1"><?= $approval1_fullname?></div>
<div id="approval2_container" class="ft1"><?= $approval2_fullname?></div>
<div id="position1_container" class="ft1"><?= $position1?></div>
<div id="position2_container" class="ft1"><?= $position2?></div>
<div id="inspector1_signContainer"><img id="inspect1_sign" src="signatures/<?= $inspector1_sign_path?>"></div>
<div id="inspector2_signContainer"><img id="inspect2_sign" src="signatures/<?= $inspector2_sign_path?>"></div>
<div id="approve1_signContainer"><img id="approve1_sign" src="signatures/<?= $approval1_sign_path?>"></div>
<div id="approve2_signContainer"><img id="approve2_sign" src="signatures/<?= $approval2_sign_path?>"></div>
<?php
	$str_recommend = "";
	if(!empty($row)){
		$trim = str_replace("[","",$row->recommendations);
		$str_recommend = str_replace("]","",$trim);
	}

?>
<div class="other_recom">
	<?php if(!empty($row)):?>
		<?php if($row->recommendations === "For confirmatory sampling / further monitoring"
				or $row->recommendations === "For issuance of Temporary/Renewal of Permit to Operate (POA) and/or Renewal of Discharge Permit (DP)"
				or $row->recommendations === "For accreditation of Pollution Control Officer (PCO)/Seminar requirement of Managing Head"
				or $row->recommendations === "For submission of Self Monitoring Report (SMR)/Compliance Monitoring Report(CMR)"
				or $row->recommendations === "For issuance of Notice of Meeting(NOM)/Technical Conference(TC)"
				or $row->recommendations === "For issuance of Notice of Violation (NOV)"
				or $row->recommendations === "For issuance of suspension of ECC/5 day CDO"
				or $row->recommendations === "For endorsement to Pollution Adjudication Board (PAB)"):?>
				<P class="ft8"></P>
		<?php else:?>
			<P class="ft8"><?= $str_recommend?></P>
		<?php endif;?>
	<?php endif;?>
</div>
<?php if(!empty($row)):?>
	<div class="chk_fo_air_quality_comp"></div>
	<div class="chk_fo_air_quality_nc"></div>
	<div class="chk_fo_air_quality_na"></div>

	<div class="chk_fo_water_quality_comp"></div>
	<div class="chk_fo_water_quality_nc"></div>
	<div class="chk_fo_water_quality_na"></div>

	<div class="chk_fo_solid_waste_comp"></div>
	<div class="chk_fo_solid_waste_nc"></div>
	<div class="chk_fo_solid_waste_na"></div>

	<div class="chk_fo_commitment_comp"></div>
	<div class="chk_fo_commitment_nc"></div>
	<div class="chk_fo_commitment_na"></div>

	<div class="chk_recom_1"></div>
	<div class="chk_recom_2"></div>
	<div class="chk_recom_3"></div>
	<div class="chk_recom_4"></div>
	<div class="chk_recom_5"></div>
	<div class="chk_recom_6"></div>
	<div class="chk_recom_7"></div>
	<div class="chk_recom_8"></div>
	<div class="chk_recom_9"></div>
<?php endif;?>
<DIV id="id4_1">
<DIV id="id4_1_1">
<P class="p0 ft0"><NOBR><?= $Header?></NOBR> Rev. 00</P>
<P class="p53 ft55"><SPAN class="ft6">3.3.4</SPAN><SPAN class="ft58">Air Quality Management</SPAN></P>
<P class="p54 ft8"><IMG src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAAPCAYAAAAlH6X5AAAAGUlEQVQImWNgYGD4z8TAwMBACcHw//9/BgBUCwQXlMX2mgAAAABJRU5ErkJggg==" id="p4inl_img1"><IMG src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAAPCAYAAAAlH6X5AAAAGUlEQVQImWNgYGD4z8TAwMBACcHw//9/BgBUCwQXlMX2mgAAAABJRU5ErkJggg==" id="p4inl_img2"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Compliant</P>
</DIV>
<DIV id="id4_1_2">
<P class="p0 ft29"><NOBR>Non-compliant</NOBR></P>
</DIV>
<DIV id="id4_1_3">
<P class="p0 ft29">Not applicable</P>
</DIV>
</DIV>
<DIV id="id4_2">
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p49 ft55"><SPAN class="ft6">3.3.5</SPAN><SPAN class="ft58">Water Quality Management</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t5">
<TR>
	<TD class="tr0 td180"><P class="p46 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td182"><P class="p47 ft43">Not applicable</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td183"><P class="p48 ft56">__________________________________________________________________________________________________</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p49 ft55"><SPAN class="ft6">3.3.6</SPAN><SPAN class="ft54">Solid Waste Management</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t6">
<TR>
	<TD class="tr0 td184"><P class="p55 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td185"><P class="p51 ft43">Not applicable</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td183"><P class="p48 ft56">__________________________________________________________________________________________________</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p49 ft55"><SPAN class="ft6">3.3.7</SPAN><SPAN class="ft54">Commitment/s from previous Technical Conference</SPAN></P>
<TABLE cellpadding=0 cellspacing=0 class="t7">
<TR>
	<TD class="tr0 td186"><P class="p56 ft8">Compliant</P></TD>
	<TD class="tr0 td181"><P class="p9 ft8"><NOBR>Non-compliant</NOBR></P></TD>
	<TD class="tr0 td187"><P class="p57 ft43">Not applicable</P></TD>
</TR>
<TR>
	<TD colspan=3 class="tr4 td188"><P class="p48 ft56">_________________________________________________________________________________________________</P></TD>
</TR>
</TABLE>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p58 ft50"><SPAN class="ft6">4.</SPAN><SPAN class="ft59">Remarks:</SPAN></P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p0 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p45 ft57">__________________________________________________________________________________________________</P>
<P class="p58 ft3"><SPAN class="ft6">5.</SPAN><SPAN class="ft60">RECOMMENDATIONS</SPAN></P>
<P class="p59 ft1">For confirmatory sampling / further monitoring</P>
<P class="p60 ft11">For issuance of Temporary/Renewal of Permit to Operate (POA) and/or Renewal of Discharge Permit (DP)</P>
<P class="p61 ft1">For accreditation of Pollution Control Officer (PCO)/Seminar requirement of Managing Head</P>
<P class="p60 ft1">For submission of Self Monitoring Report (SMR)/Compliance Monitoring Report(CMR)</P>
<P class="p60 ft2">For issuance of Notice of Meeting(NOM)/Technical Conference(TC)</P>
<P class="p60 ft1">For issuance of Notice of Violation (NOV)</P>
<P class="p60 ft1">For issuance of suspension of ECC/5 day CDO</P>
<P class="p60 ft1">For endorsement to Pollution Adjudication Board (PAB)</P>
<P class="p60 ft1">Other recommendations:</P>
<P class="p62 ft12">_______________________________________________________________________________________________</P>
<P class="p63 ft12">_______________________________________________________________________________________________</P>
<P class="p64 ft12">_______________________________________________________________________________________________</P>
<P class="p49 ft1">Submitted by:</P>
<TABLE cellpadding=0 cellspacing=0 class="t8">
<TR>
	<TD class="tr15 td189"><P class="p65 ft1">_____________________________</P></TD>
	<TD class="tr15 td190"><P class="p66 ft12">Reviewed by:</P></TD>
</TR>
<TR>
	<TD class="tr20 td189"><P class="p14 ft61">Signature over Printed Name</P></TD>
	<TD class="tr20 td190"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr1 td189"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr1 td190"><P class="p67 ft3">_____________________________</P></TD>
</TR>
<TR>
	<TD class="tr4 td189"><P class="p65 ft62">___________________________________</P></TD>
	<?php if(strpos($chkdata, $emedStr) !== false && strpos($chkrowDept, $emedStr) !== false):?>
		<TD class="tr4 td190"><P class="p68 ft1">Chief, AWECMES or <NOBR>PEMU-Head</NOBR></P></TD>
	<?php elseif(strpos($chkdata, $pemuStr) !== false && strpos($chkrowDept, $pemuStr) !== false):?>
		<TD class="tr4 td190"><P class="p72 ft1">PEMU-Head</P></TD>
	<?php elseif(strpos($chkrowDept, $emedStr) !== false):?>
		<TD class="tr4 td190"><P class="p68 ft1">Chief, AWECMES or <NOBR>PEMU-Head</NOBR></P></TD>
	<?php elseif(strpos($chkrowDept, $pemuStr) !== false):?>
		<TD class="tr4 td190"><P class="p72 ft1">PEMU-Head</P></TD>
	<?php endif;?>
</TR>
<TR>
	<TD class="tr18 td189"><P class="p69 ft63">Position</P></TD>
	<TD class="tr18 td190"><P class="p9 ft33">&nbsp;</P></TD>
</TR>

<TR>
	<TD class="tr24 td189"><P class="p65 ft1">_____________________________</P></TD>
	<TD class="tr24 td190"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td189"><P class="p14 ft62">Signature over Printed Name</P></TD>
	<?php if(strpos($chkrowDept, $emedStr) !== false):?>
		<TD class="tr4 td190"><P class="p70 ft11">Noted by:</P></TD>
	<?php endif;?>

</TR>
<TR>
	<TD class="tr2 td189"><P class="p9 ft62">___________________________________</P></TD>
	<TD class="tr2 td190"><P class="p9 ft9">&nbsp;</P></TD>
</TR>
<TR>
	<TD class="tr4 td189"><P class="p71 ft55">Position</P></TD>
	<?php if(strpos($chkrowDept, $emedStr) !== false):?>
		<TD class="tr4 td190"><P class="p67 ft50">_____________________________</P></TD>
	<?php endif;?>
</TR>
<TR>
	<TD class="tr3 td189"><P class="p9 ft9">&nbsp;</P></TD>
	<?php if(strpos($chkrowDept, $emedStr) !== false):?>
		<TD class="tr3 td190"><P class="p72 ft2">Chief, EMED</P></TD>
	<?php endif;?>
</TR>

<TR>
	<TD class="tr25 td189"><P class="p9 ft9">&nbsp;</P></TD>
	<TD class="tr25 td190"><P class="p48 ft8">Page 4 of 4</P></TD>
</TR>
</TABLE>
</DIV>
</DIV>
<BR>
<BR>
<BR>
<BR>
<div id="page_5">
	<style>
		#attach_container{
			position: relative;
			width: 700px;
			margin-top: 30px;
			text-align: center;
		}
		#attachments_img{
			width: 400px;
			height: 400px;
		}

		#attachments_description{
			margin: 20px 100px 0 100px;
			padding: 5px;
			border:1px solid black;
			text-align: center;
			word-wrap: break-word;
		}
	</style>
	<?php if($attachments != ""):?>
		<P class="ft0">PHOTO DOCUMENTATION:</P>
		<br>
		<?php $num = 1?>
		<?php foreach($attachments as $items):?>
			<?php $image = base64_encode(file_get_contents(str_replace(' ', '%20', $items->image_path)))?>
			<div id="attach_container">
				<img id="attachments_img" src="data:image/png;base64,<?= $image?>">
			</div>
			<div id="attachments_description">
				<p class="ft1">Figure <?= $num?>, <?= $items->description?></p>
				<p class="ft1">Longitude: <?= $items->longitude?>, Latitude: <?= $items->latitude?></p>
			</div>
			<?php $num++?>
		<?php endforeach;?>
	<?php endif?>
</div>
</BODY>
</HTML>
