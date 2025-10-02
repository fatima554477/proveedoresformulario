<div id="content">     
			<hr/>
		<strong>	  <p class="mb-0 text-uppercase" ><img src="includes/contraer31.png" id="mostrar9" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar9" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;CONDICIONES COMERCIALES</p></strong></div>
<div  id="mensajeMETODOP2">
<div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $metododepagoporcentaje ; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $metododepagoporcentaje ; ?>%</div></div></div>
								
	        <div id="target9" style="display:block;"  class="content2">
			
        <div class="card">
          <div class="card-body">

					  
	<form class="row g-3 needs-validation was-validated" novalidate="" id="PMETODOPAGOform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
	
	   
                     
						
                        <div class="col-md-4"style="background:#fbeee6">
                          <strong><label for="validationCustom01" class="form-label">CONDICIONES DE PAGO</label></strong>
                          <input type="text" class="form-control" id="validationCustom01" value="<?php echo $P_CONDICIONES_DE_PAGO; ?>" required="" name="P_CONDICIONES_DE_PAGO">
                          <div class="valid-feedback">Bien!</div>
                        </div>
						
                        
                        
                        <div class="col-md-4"style="background:#fef5e7">
                          <strong><label for="validationCustom01" class="form-label">LÍMITE DE CREDITO</label></strong>
                       
                          <input type="text" class="form-control" id="validationCustom01" value="<?php echo $P_LIMITE_DE_CREDITO; ?>" required="" name="P_LIMITE_DE_CREDITO">
                          <div class="valid-feedback">Bien!</div>
                        </div>
						
						
						
                        <div class="col-md-4"style="background:#d4f6c8">
                          <strong><label for="validationCustom01" class="form-label">FECHA DE INICIO DEL NUEVO CONVENIO:</label></strong>
                          <input type="date" class="form-control" id="validationCustom01" value="<?php echo $P_FECHA_INICIO_NUEVO_CONVENIO; ?>" required="" name="P_FECHA_INICIO_NUEVO_CONVENIO">
                          <div class="valid-feedback">Bien!</div>
                      
                        </div>
                        <div class="col-md-4"style="background:#fbeee6">
                          <strong><label for="validationCustom01" class="form-label">FECHA DE FINALIZACIÓN DEL CONVENIO:</label></strong>
                          <input type="date" class="form-control" id="validationCustom01" value="<?php echo $P_FECHA_FINALIZACION_CONVENIO; ?>" required="" name="P_FECHA_FINALIZACION_CONVENIO">
                          <div class="valid-feedback">Bien!</div>
                        </div>
                        <div class="col-md-4"style="background:#fef5e7">
                          <strong><label for="validationCustom01" class="form-label">PORCENTAJE DE COMISIÓN QUE OTORGA</label></strong>
                          <input type="text" class="form-control" id="validationCustom01" value="<?php echo $P_PORCENTAJE_COMISION_OTORGA; ?>" required="" name="P_PORCENTAJE_COMISION_OTORGA">
                          <div class="valid-feedback">Bien!</div>
                        </div>
                       <strong><p>DOCUMENTACIÓN NO MAYOR DOS MESES, &nbsp; POR FAVOR ACTUALIZAR CONSTANTEMENTE TUS DOCUMENTOS</p></strong>
                       <table>  <tr>           
	<input type="hidden" name="VALIDAMETODOPAGO" value="VALIDAMETODOPAGO" />	
 
 
 

	<th>
<?php if($conexion->variablespermisos('','METODO_DE_PAGO','guardar')=='si'){ ?>

<button class="btn btn-sm btn-outline-success px-5" type="button" id="enviarMETODOPAGO">GUARDAR</button><div style="
 position: absolute;
    top: 75%; 
    right: 50%;
    transform: translate(50%,-50%);
    text-transform: uppercase;
    font-family: verdana;
    font-size: 2em;
    font-weight: 800;
    color: #f5f5f5;
    text-shadow: 1px 1px 1px #919191,
        1px 2px 1px #919191,
        1px 3px 1px #919191,
        1px 4px 1px #919191,
        1px 5px 1px #919191,
        1px 6px 1px #919191,
        1px 7px 1px #919191,
        1px 8px 1px #919191,
        1px 9px 1px #919191,
        1px 10px 1px #919191,
    1px 18px 6px rgba(16,16,16,0.4),
    1px 22px 10px rgba(16,16,16,0.2),
    1px 25px 35px rgba(16,16,16,0.2),
    1px 30px 60px rgba(16,16,16,0.4);"  id="mensajeMETODOP"><th></tr><?php } ?></table>
                    


</table></tr> 
<?php if($conexion->variablespermisos('','METODO_DE_PAGO','email')=='si'){ ?>   <table><tr>      

         <td ><textarea style="width:500px"  style="float:right" placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"  name="METODOPAGO_ENVIAR_IMAIL" id="METODOPAGO_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $METODOPAGO_ENVIAR_IMAIL; ?></textarea></td>
           <td > <button  class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_email_metodopago">ENVIAR POR EMAIL</button>  <?php } ?></td>   
          </tr>
          </table>
                         </form>   
						 
                          </div>
						   </div>
						 </div>
						