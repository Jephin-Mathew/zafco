

<!-- Change or deletion of the name attributes in the input tag will lead to empty values on record submission-->

<link href="css/form.css" rel="stylesheet" type="text/css"><script src="js/validation.js"></script>
@if(isset($success))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        {{ $success }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" id="close-alert-btn" style="backround:none;border:none;margin-right:0;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <script>
        // Add event listener to the close button
        document.getElementById('close-alert-btn').addEventListener('click', function () {
            document.getElementById('success-alert').style.display = 'none';
            this.style.display = 'none'; // Hide the close button
        });
    </script>
@endif



<!-- Change or deletion of the name attributes in the input tag will lead to empty values on record submission-->

     
<div class="zf-templateWidth"><form action='https://forms.zohopublic.com/zafcofzco/form/Test/formperma/tTmbVfQ4NzH1loyfafFw5xKFqrUW-FDMMZYXs_cSsnk/htmlRecords/submit' name='form' method='POST' onSubmit='javascript:document.charset="UTF-8"; return zf_ValidateAndSubmit();' accept-charset='UTF-8' enctype='multipart/form-data' id='form'><input type="hidden" name="zf_referrer_name" value=""><!-- To Track referrals , place the referrer name within the " " in the above hidden input field -->
<input type="hidden" name="zf_redirect_url" value=""><!-- To redirect to a specific page after record submission , place the respective url within the " " in the above hidden input field -->
<input type="hidden" name="zc_gad" value=""><!-- If GCLID is enabled in Zoho CRM Integration, click details of AdWords Ads will be pushed to Zoho CRM -->
<div class="zf-templateWrapper"><!---------template Header Starts Here---------->


<div class="body">
    <ul class="zf-tempHeadBdr">
        <div class="zf-tempHeadContBdr">
           <h2 class="zf-frmTitle"><em>Zafco <span class="headspan">Registration Form</span></em></h2>
           <p class="zf-frmDesc"></p>
           <div class="zf-clearBoth"></div>
        </div>
     </div>

<!---------template Header Ends Here---------->
<!---------template Container Starts Here---------->
<div class="AllignFields">
<div class="zf-subContWrap zf-topAlign"><ul>


<div class="Zafcoformfields">
<!---------Name Starts Here----------> 
<div class="Name">
<li class="zf-tempFrmWrapper zf-name zf-namemedium"><label class="zf-labelName"> 
Name 
<em class="zf-important">*</em>
</label>
<div 
class="zf-tempContDiv zf-twoType"  
>
<div
class="zf-nameWrapper"  
>
<span> <input type="text" maxlength="255" name="Name_First" fieldType=7 placeholder="First Name"/> <label></label>
 </span> 
 </span> </span>
<span> <input type="text" maxlength="255" name="Name_Last" fieldType=7 placeholder="Last Name"/> <label></label>
 </span> 
 </span> </span>
<div class="zf-clearBoth"></div></div><p id="Name_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>
<!---------Name Ends Here----------> 




<!---------Email Starts Here---------->  
<div class="Email">
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName"> 
Email 
</label>
<div class="zf-tempContDiv">
<span> <input fieldType=9  type="text" maxlength="255" name="Email" checktype="c5" value="" placeholder=""/></span> <p id="Email_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>
<!---------Email Ends Here---------->  




<!---------Single Line Starts Here---------->
<div class="Country">
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName"> 
Country 
</label>
<div class="zf-tempContDiv">
<span> <input type="text" name="SingleLine" checktype="c1" value="" maxlength="255" fieldType=1 placeholder=""/></span> <p id="SingleLine_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>
<!---------Single Line Ends Here---------->



<!---------Phone Starts Here----------> 
<div class="Phone">
<li  class="zf-tempFrmWrapper zf-small"><label class="zf-labelName" > 
Phone 
</label>
<div class="zf-tempContDiv zf-phonefld">
<div class="zf-phwrapper zf-phNumber">


<span> <input type="text" compname="PhoneNumber" name="PhoneNumber_countrycode" maxlength="20" checktype="c7" value="" phoneFormat="1" isCountryCodeEnabled=false fieldType="11" id="international_PhoneNumber_countrycode" valType="number" phoneFormatType="1" placeholder="Number" />
<label></label> </span>
<div class="zf-clearBoth"></div></div><p id="PhoneNumber_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>


<!---------Phone Ends Here----------> 



<!---------Dropdown Starts Here---------->
<div class="Dropdown">
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName" >
Are you a business / individual
</label>
<div class="zf-tempContDiv">
<select class="zf-form-sBox" name="Radio" id = "Radio" checktype="c1" onchange="Businessinvidual()" >
<option selected="true" value="-Select-">-Select-</option>
<option value="Business">Business</option>
<option value="Individual">Individual</option>
</select><p id="Radio_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>
<!---------Dropdown Ends Here---------->




<!---------Single Line Starts Here---------->
<div class="des" style="display: none;" id="bdd">
<div class="Companyname" >
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName" > 
Company Name 
</label>
<div class="zf-tempContDiv">
<span> <input type="text" name="SingleLine1" checktype="c1" value="" maxlength="255" fieldType=1 placeholder=""/></span> <p id="SingleLine1_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>
</div>
<!---------Single Line Ends Here---------->
</div>
</div>




<!---------Section Starts Here----------> 
<li class="zf-tempFrmWrapper zf-section"><h2>What are you looking for</h2>
<p></p></li><!---------Section Ends Here----------> 

<div class="Desionboxcss">
<!---------Decision Starts Here---------->
<?php 
$i=0;
?> 
@foreach($productList as $key => $productItem)
<?php 
$i++;
?>
<div class="{{$productItem->title}}">
<li class="zf-tempFrmWrapper zf-decesion "><div class="zf-tempContDiv">
<input type="checkbox" checktype="c1" id=<?php echo "DecisionBox".$i;?> onchange="toggle('<?php echo 'DecisionBox'.$i;?>','<?php echo $productItem->title.'dropdown';?>')"     name="<?php echo 'DecisionBox'.$i;?>"/>
<label for=<?php echo 'DecisionBox'.$i;?> class="zf-labelName">{{$productItem->title}}
</label>
<p id=<?php echo 'DecisionBox'.$i.'_error';?> class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li><!---------Decision Ends Here----------> 




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function () {
    $("#DecisionBox1").on("change", function (e) {
        var product_id = $(this).val();

        $.ajax({
            url: "/product/get-brand",
            method: "POST",
            data: { "product_id": product_id },
            success: function (html) {
                $("#dropdown2").html(html);
            },
            error: function (error) {
                console.error(error);
            }
        });
    });
});
</script>

<div class="zf-tempFrmWrapper zf-small1" id=<?php echo $productItem->title.'dropdown';?> style="display: none; ">
    <li class="zf-tempFrmWrapper zf-small">
        <label class="zf-labelName">{{$productItem->title}}</label>
        <div class="zf-tempContDiv">
            <select class="zf-form-sBox" name="Dropdown2" checktype="c1" id="Dropdown2" onchange="tyresdropdown()">
                <option selected="true" value="-Select-">-Select-</option>
                  	@foreach($brandList as $key => $brandItem)
                              @if(!in_array($brandItem->id, [11, 7, 9, 12]))

                                @continue
                            @endif
                                <option value="{{ $brandItem->id }}"> {{ $brandItem->title  }}</option>
                                @endforeach
               
                <option value="Other&#x28;please&#x20;specify&#x29;">Other&#x28;please specify&#x29;</option>
            </select>
            <p id="Dropdown2_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
        </div>
        <div class="zf-clearBoth"></div>
    </li>
<!----kkkkk-->
<div class="tyrType" style="display: none;" id="final">
    <li class="zf-tempFrmWrapper zf-small">
        <label class="zf-labelName">Tyre Type</label>
        <div class="zf-tempContDiv">
            <select class="zf-form-sBox" name="Dropdown" checktype="c1" id="Dropdown">
                <option selected="true" value="-Select-">-Select-</option>
            </select>
            <p id="Dropdown_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
        </div>
        <div class="zf-clearBoth"></div>
    </li>
</div>

    <!---------Dropdown Ends Here---------->


<!---------Multiple Line Starts Here---------->

<div class="tyredescrption"  id = "td" style="display: none;">
<li class="zf-tempFrmWrapper"><label class="zf-labelName"> 
    Tyre Description 
    </label>
    
    <div class="zf-tempContDiv">
    <span> <textarea name="MultiLine1"  checktype="c1" maxlength="65535" placeholder=""></textarea> </span><p id="MultiLine1_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
 
</div><div class="zf-clearBoth"></div></li>

</div>
</div>
</div>
    <!---------Multiple Line Ends Here---------->
    @endforeach



<!---------Decision Starts Here----------> 


<div class="Batteries" >
<li class="zf-tempFrmWrapper zf-decesion "><div class="zf-tempContDiv">
<input type="checkbox" checktype="c1" id="DecisionBox" onchange="toggleTextAr('DecisionBox','batteriesdropdown')"    name="DecisionBox"/>
<label for="DecisionBox" class="zf-labelName">Batteries
</label>
<p id="DecisionBox_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li>


<!---------Dropdown Starts Here---------->
<div class="zf-tempFrmWrapper zf-small" id="batteriesdropdown" style="display: none;">
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName">
    Batteries
    </label>
    <div class="zf-tempContDiv">
    <select class="zf-form-sBox" name="Dropdown3" id="Dropdown3" checktype="c1"  onchange="checkBatteriesDropdown()">
    <option selected="true" value="-Select-">-Select-</option>
    <option value="Zeetex">Zeetex</option>
    <option value="Gazelle&#x20;Gold">Gazelle Gold</option>
    <option value="Topline">Topline</option>
    <option value="Other&#x28;Please&#x20;specify&#x29;">Other&#x28;Please specify&#x29;</option>
    </select><p id="Dropdown3_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
    </div><div class="zf-clearBoth"></div></li>
    <div class="des" style="display: none;" id="bd">
        <li class="zf-tempFrmWrapper zf-smalll"><label class="zf-labelName"> 
            Battery Description 
            </label>
            <div class="zf-tempContDiv">
            <span> <textarea name="MultiLine3" checktype="c1" maxlength="65535" placeholder=""></textarea> </span><p id="MultiLine3_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
            </div><div class="zf-clearBoth"></div></li>
        </div>
</div>
 <!---------Dropdown Ends Here---------->

<!----->
<!---------Multiple Line Starts Here---------->

    <!---------Multiple Line Ends Here---------->
</div>


<!---------Decision Ends Here----------> 


<!---------Decision Starts Here----------> 
<div class="Lubricantes">
<li class="zf-tempFrmWrapper zf-decesion "><div class="zf-tempContDiv">
<input type="checkbox" checktype="c1" id="DecisionBox2" onchange="toggleTextArea('DecisionBox2','Lubricantsdescription')" name="DecisionBox2"/>
<label for="DecisionBox2" class="zf-labelName">Lubricants
</label>

<p id="DecisionBox2_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li><!---------Decision Ends Here----------> 


<!---------Multiple Line Starts Here---------->

<div class="zf-tempFrmWrapper zf-smalll" id="Lubricantsdescription" style="display: none;" >
<li class="zf-tempFrmWrapper zf-smalll"><label class="zf-labelName"> 
    Lubricant Description 
    </label>
    <div class="zf-tempContDiv">
        
    <span> <textarea name="MultiLine2" checktype="c1" maxlength="65535" placeholder=""></textarea> </span><p id="MultiLine2_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
    </div><div class="zf-clearBoth"></div></li><!---------Multiple Line Ends Here---------->
</div>
</div>

<!---------Decision Starts Here----------> 
<div class="Tubes">
<li class="zf-tempFrmWrapper zf-decesion "><div class="zf-tempContDiv">
<input type="checkbox" checktype="c1" id="DecisionBox3" onchange="toggleTextArea('DecisionBox3','Tubesdescrption')" name="DecisionBox3"/>
<label for="DecisionBox3" class="zf-labelName">Tubes
</label>
<p id="DecisionBox3_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li><!---------Decision Ends Here----------> 
<!---------Multiple Line Starts Here---------->
<div class="zf-tempFrmWrapper zf-smalll" id="Tubesdescrption" style="display: none;" >
<li class="zf-tempFrmWrapper zf-small"><label class="zf-labelName"> 
    Tubes Description 
    </label>
    <div class="zf-tempContDiv">
    <span> <textarea name="MultiLine" checktype="c1" maxlength="65535" placeholder=""></textarea> </span><p id="MultiLine_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
    </div><div class="zf-clearBoth"></div></li><!---------Multiple Line Ends Here---------->
</div>
    <!---------Multiple Line Starts Here---------->
</div>

<!---------Decision Starts Here----------> 
<div class="Other">
<li class="zf-tempFrmWrapper zf-decesion"><div class="zf-tempContDiv">
<input type="checkbox" checktype="c1" id="DecisionBox4" onchange="toggleTextArea('DecisionBox4','ServicesDescription')" name="DecisionBox4"/>
<label for="DecisionBox4" class="zf-labelName">Other
</label>
<p id="DecisionBox4_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
</div><div class="zf-clearBoth"></div></li><!---------Decision Ends Here---------->




<div class="zf-tempFrmWrapper zf-smalll" id="ServicesDescription" style="display: none;" >
                              
<li class="zf-tempFrmWrapper zf-smalll"><label class="zf-labelName"> 
    Other Interests Description 
    </label>
    <div class="zf-tempContDiv">
    <span> <textarea name="MultiLine4" checktype="c1" maxlength="65535" placeholder=""></textarea> </span><p id="MultiLine4_error" class="zf-errorMessage" style="display:none;">Invalid value</p>
    </div><div class="zf-clearBoth"></div></li><!---------Multiple Line Ends Here---------->
    </div>
    </div>
</div>
</div>
<div class="hide">
</ul></div><!---------template Container Ends Here---------->
</div>
<ul><li class="zf-fmFooter"><button class="zf-submitColor" >Submit</button></li></ul></div><!-- 'zf-templateWrapper' ends --></form></div><!-- 'zf-templateWidth' ends -->

<script type="text/javascript">var zf_DateRegex = new RegExp("^(([0][1-9])|([1-2][0-9])|([3][0-1]))[-](Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|JAN|FEB|MAR|APR|MAY|JUN|JUL|AUG|SEP|OCT|NOV|DEC)[-](?:(?:19|20)[0-9]{2})$");
var zf_MandArray = [ "Name_Last"]; 
var zf_FieldArray = [ "Name_First", "Name_Last", "Email", "SingleLine", "PhoneNumber_countrycode", "Radio", "SingleLine1", "DecisionBox1", "DecisionBox", "DecisionBox2", "DecisionBox3", "DecisionBox4", "Dropdown2", "Dropdown", "MultiLine1", "Dropdown3", "MultiLine3", "MultiLine2", "MultiLine", "MultiLine4"]; 
var isSalesIQIntegrationEnabled = false;
var salesIQFieldsArray = [];</script>


<!----my script-->
<script>
    function toggleTextArea(checkb,descrp) {


    var textAreaContainer = document.getElementById(descrp);
    var checkBox = document.getElementById(checkb);

    var tyredes = document.getElementById("td");
         var drop = document.getElementById("final");



    var batteriesDescription = document.getElementById("bd");

    if(textAreaContainer.style.display === "none")
    {
    textAreaContainer.style.display = "Block";
    
    }
    else
    {
    textAreaContainer.style.display="none";

    
    }
}

//////////////////////////////////////////
/////////////////////////////////////////

function Businessinvidual()
{

     var show = document.getElementById('bdd');
    var valuea = document.getElementById('Radio').value;
    console.log(valuea);

    if (valuea == "Business")
    {
show.style.display = "Block"
    }
    else
    {
        show.style.display = "none"
    }
    
    

}


///////////////////////////////////////////////
////////////////////////////////////////////////
function toggle(checkb,descrp) {
    var textAreaContainer = document.getElementById(descrp);
    var checkBox = document.getElementById(checkb);
    batteriesDropdowne = document.getElementById("Dropdown2");
    var tyredes = document.getElementById("td");
         var drop = document.getElementById("final");
         
         batteries = document.getElementById("Tyresdropdown");



    var batteriesDescription = document.getElementById("bd");

    if(textAreaContainer.style.display === "none")
    {
    textAreaContainer.style.display = "Block";
    
    
    }
    else
    {
        td.style.display="none";
        drop.style.display="none";
        batteries.style.display="none";
        batteriesDropdowne.value= "-Select-";
    
    }
}

///////////////////////////////////////////////


function toggleTextAr(checkb,descrp) {
    var textAreaContainer = document.getElementById(descrp);
    var checkBox = document.getElementById(checkb);
    batteriesDropdowne = document.getElementById("Dropdown3");
    var tyredes = document.getElementById("td");
         var drop = document.getElementById("final");



    var batteriesDescription = document.getElementById("bd");

    if(textAreaContainer.style.display === "none")
    {
    textAreaContainer.style.display = "Block";
    
    
    }
    else
    {
    textAreaContainer.style.display="none";
    batteriesDescription.style.display="none";
    
    batteriesDropdowne.value= "-Select-";
    
    }
}

//////////////////////////////////////////

    function checkBatteriesDropdown() {


        var batteriesDropdown = document.getElementById("Dropdown3");
        console.log(batteriesDropdown.value);

        var batteriesDescription = document.getElementById("bd");

       
        if (batteriesDropdown.value === "Other(Please specify)") {
            batteriesDescription.style.display="Block"
    
        } 
        else{
            batteriesDescription.style.display="none"
        }
    }
////////////////////////////////////////////////////////////////////////



  
 </script>
 <script>
    function tyresdropdown() {
        var dropdown1 = document.getElementById("Dropdown2");
        var dropdown2 = document.getElementById("Dropdown");
        var finalDiv = document.getElementById("final");
        var tyredes = document.getElementById("td");
        var drop = document.getElementById("final");






        // Clear existing options in dropdown2
        dropdown2.innerHTML = '';

        if (dropdown1.value !== "-Select-") {
            // Populate options based on the selected value in dropdown1
            var optgroup = document.createElement('optgroup');
            optgroup.label = "Tyre Type";

            if (dropdown1.value === "Armstrong" || dropdown1.value === "Zeetex") {
                // Options for Armstrong or Zeetex
                optgroup.appendChild(createOption("Commercial Tyre"));
                optgroup.appendChild(createOption("Passenger Tyre"));
            } else if (dropdown1.value === "Otani") {
                // Options for Otani
                optgroup.appendChild(createOption("Commercial Tyre"));
                optgroup.appendChild(createOption("Passenger Tyre"));
                optgroup.appendChild(createOption("OTR Tyre"));
            }

            dropdown2.appendChild(optgroup);
            finalDiv.style.display = "block";
        } else {
            finalDiv.style.display = "none";
            
        }

        // Additional functionality from the second script
        console.log(dropdown1.value);

        if (dropdown1.value === "Other(please specify)") {
            tyredes.style.display = "block";
        } else {
            tyredes.style.display = "none";
        }

        if (dropdown1.value === "Armstrong" || dropdown1.value === "Zeetex" || dropdown1.value === "Otani") {
            drop.style.display = "block";
        } else {
            drop.style.display = "none";

        }
    }

    function createOption(value) {
        var option = document.createElement('option');
        option.value = value;
        option.textContent = value;
        return option;
    }
</script>






