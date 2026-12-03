<?php
	global $supportedLanguages;
	include(LAYOUTPATH.'languages/layer_formular_'.rolle::$language.'.php'); ?>
<script language="JavaScript" src="funktionen/selectformfunctions.js" type="text/javascript"></script>
<script type="text/javascript">

	function toggleAutoClassForm(){
		form = document.getElementById('autoClassForm');
		if(form.style.display == 'none')form.style.display = ''
			else form.style.display = 'none';
	}

	function updateAutoClassesForm(){
		if (document.GUI.classification_method.value == 1) {
			document.getElementById('tr_num_classes').style.display='none';
			document.getElementById('tr_color').style.display='none';
		}
		else {
			document.getElementById('tr_num_classes').style.display='';
			document.getElementById('tr_color').style.display='';
		}
	}
	
	function checkClassCompleteness(){
		message([{ type: 'info', msg: '<? echo $strCheckClassCompleteness; ?>...'}]);
		message([{ type: 'info', msg: ' '}]);
		ahah('index.php', 'go=checkClassCompleteness&layer_id=' + document.GUI.selected_layer_id.value, new Array(document.getElementById('messages').childNodes[1].childNodes[1]), new Array("sethtml"));
	}

	function selectall(checkbox) {
    const checkboxes = document.querySelectorAll('[name^="class_id["]');
  	// Wenn mindestens eine Checkbox unchecked ist → alle checken,
    // ansonsten alle unchecken.
  	const checked = [...checkboxes].some(checkbox => !checkbox.checked);

    checkboxes.forEach(checkbox => {
        checkbox.checked = checked;
    });
		checkbox.checked = checked;
	}

	function delete_selected() {
		check = confirm('Wollen Sie die ausgewählten Klassen wirklich löschen?');
		if (check == true) {
			document.GUI.go.value = 'Klasseneditor_Klasse_Löschen';
			document.GUI.submit();
		}
	}

	function collapse_classes() {
		const collapsed = document.getElementById('classes_collapse').checked;
		const trs = document.querySelectorAll('.listen-tr');
    trs.forEach(tr => {
      tr.classList.toggle('class_collapsed', collapsed);
    });
	}

	function expand_classes(tr) {
		const collapsed = document.getElementById('classes_collapse').checked;
		if (!collapsed || event.target.closest('td') !== event.target) {
			return;
		}
    const tbody = tr.parentElement;
    tbody.querySelectorAll(':scope > tr').forEach(row => {
      row.classList.toggle('class_collapsed');
    });
	}

	
</script>

<style>
	.navigation{
		border-collapse: collapse; 
		width: 100%;
		min-width: 940px;
		background:rgb(248, 248, 249);
	}
	.navigation th{
		border: 1px solid #bbb;
		border-collapse: collapse;
		width: 17%;
	}
	.navigation th div{
		padding: 3px;
		padding: 9px 0 9px 0;
		width: 100%;
	}	
	.navigation th:not(.navigation-selected) a{
		color: #888;
	}	
	.navigation th:not(.navigation-selected):hover{
		background-color: rgb(238, 238, 239);
	}
	.navigation-selected{
		background-color: #c7d9e6;
	}
	.navigation-selected div{
		color: #111;
	}


	#layer_klasseneditor>tbody>tr>td {
    border-top: 1px solid #ccc;
    border-bottom: 1px solid #ccc;
	}

	#layer_klasseneditor>tbody>tr>td:nth-child(n+7) {
			border-left: 1px solid #ccc;
	}

	#layer_klasseneditor>tbody>tr>td:last-child {
			border-right: 1px solid #ccc;
	}


	/* Grundzustand und Animation */
	.listen-tr,
	.listen-tr * {
		transition:
        padding 0.3s ease,
        height 0.3s ease,
        line-height 0.3s ease,
        font-size 0.3s ease,
        opacity 0.5s ease;
	}


	/* Eingeklappte Elemente */
	.class_collapsed:not(:first-child) td,
	.class_collapsed:not(:first-child) input,
	.class_collapsed:not(:first-child) i,
	.class_collapsed textarea,
	.class_collapsed table,
	.class_collapsed img,
	.class_collapsed:first-child>td:not(.classification_td) input {
		height: 0 !important;
		min-height: 0 !important;
		padding: 0 !important;
		margin: 0 !important;
		border-width: 0 !important;
		line-height: 0 !important;
	}


	.class_collapsed:first-child>td {
    border-top: 1px solid #adadad !important;
	}

	.class_collapsed:first-child>td {
			border-bottom: 1px solid #adadad !important;
	}

	.class_collapsed>td:first-child {
			border-left: 1px solid #adadad !important;
	}

	.class_collapsed>td:last-child {
			border-right: 1px solid #adadad !important;
	}

	.class_collapsed>td {
			border-left: none !important;
			border-right: none !important;
	}


	/* Schriftgröße */
	.class_collapsed:not(:first-child) input, 
	.class_collapsed:not(:first-child) td, 
	.class_collapsed:not(:first-child) a {
		font-size: 0 !important;
	}

	/* Schnelles Ausblenden */
	.class_collapsed:not(:first-child),
	.class_collapsed:first-child td:not(.classification_td)>* {
		opacity: 0;
    transition: opacity 0.1s ease;
	}

	/* Innere Tabellen */
	.class_collapsed table {
		border-spacing: 0;
	}


</style>

<table>
	<tr>
    <td style="">
			<span class="px17 fetter"><? echo $strLayer;?>:</span>
      <select id="selected_layer_id" style="width:250px" size="1" name="selected_layer_id" onchange="document.GUI.submit();" <?php if(count($this->layerdaten['ID'])==0){ echo 'disabled';}?>>
      <option value="">--------- <?php echo $this->strPleaseSelect; ?> --------</option>
        <?
    		for($i = 0; $i < count($this->layerdaten['ID']); $i++){
    			echo '<option';
    			if($this->layerdaten['ID'][$i] == $this->formvars['selected_layer_id']){
    				echo ' selected';
    			}
					echo ' value="'.$this->layerdaten['ID'][$i].'">' . $this->layerdaten['Bezeichnung'][$i] . ($this->layerdaten['alias'][$i] != '' ? ' [' . $this->layerdaten['alias'][$i] . ']' : '') . '</option>';
    		}
    	?>
      </select>
		</td>
  </tr>
</table>

<? if($this->formvars['selected_layer_id'] != ''){ ?>

<table border="0" cellpadding="0" cellspacing="0" bgcolor="<?php echo $bgcolor; ?>" style="margin: 10px">
	<tr align="center"> 
		<td style="width: 100%;">
			<table cellpadding="0" cellspacing="0" class="navigation">
				<tr>
					<th><a href="index.php?go=Layereditor&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strCommonData; ?></div></a></th>
					<th class="navigation-selected"><a href="index.php?go=Klasseneditor&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strClasses; ?></div></a></th>
					<th><a href="index.php?go=Style_Label_Editor&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strStylesLabels; ?></div></a></th>
					<? if(in_array($this->layerdata['connectiontype'], [MS_POSTGIS, MS_WFS])){ ?>
					<th><a href="index.php?go=Attributeditor&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strAttributes; ?></div></a></th>
					<? } ?>
					<th><a href="index.php?go=Layereditor&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&stellenzuweisung=1&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strStellenAsignment; ?></div></a></th>
					<? if(in_array($this->layerdata['connectiontype'], [MS_POSTGIS, MS_WFS])){ ?>
					<th><a href="index.php?go=Layerattribut-Rechteverwaltung&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>"><div><? echo $strPrivileges; ?></div></a></th>
					<? } ?>
				</tr>
			</table>
		</td>
	</tr>
	<?	if ($this->classes[0]['classification'] != '') { ?>
	<tr>
		<td align="right" valign="bottom" style="height: 30px"><input type="checkbox" id="classes_collapse" onchange="collapse_classes()"><label for="classes_collapse">Klassen zusammenfassen</label></td>
	</tr>
	<? } ?>
	<tr>
		<td align="center" style="padding-top: 10px;">
		<table id="layer_klasseneditor" border="0" cellspacing="0" cellpadding="3" style="min-width: 1310px; background-color: #f8f8f9; width: 100%; border:1px solid <?php echo BG_DEFAULT ?>">
			<tbody>
				<tr>
					<td style="border-bottom:1px solid #C3C7C3"></td>
					<td style="border-bottom:1px solid #C3C7C3"></td>
					<td style="border-bottom:1px solid #C3C7C3">&nbsp;<?php echo $strID; ?></td>
					<td style="border-bottom:1px solid #C3C7C3">&nbsp;<?php echo $strClass; ?></td><?
					foreach($supportedLanguages as $language){
						if ($language != 'german') { ?>
							<td style="border-bottom:1px solid #C3C7C3">&nbsp;<?php echo $strClass.' '.$language; ?></td><?
						}
					} ?>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3"><?php echo $strExpression; ?></td>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3"><?php echo $strText; ?></td>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3"><?php echo $strClassification; ?>&nbsp;
					<span data-tooltip="Für einen Layer lassen sich verschiedene Klassifizierungen erstellen. Klassen mit dem gleichen Eintrag im Klassen-Feld 'Klassifizierung' gehören zu einer Klassifizierung. Welche Klassifizierung in einem Layer verwendet wird, wird über das Layer-Feld 'Klassifizierung' festgelegt."></span>
					</td>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3"><?php echo $strLegendGraphic; ?>&nbsp;
					<span data-tooltip="Wird hier der Name einer Grafikdatei aus dem Ordner custom/graphics angegeben, wird diese Grafik an Stelle der vom MapServer erzeugten Grafik in der Legende angezeigt. Außerdem kann hier die Höhe und Breite der Legendengrafik angegeben werden."></span>
					</td>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3; width: 100px"><?php echo $strOrder; ?>&nbsp;
						<span style="--left: -400px" data-tooltip="Hier kann die Klassifizierungsreihenfolge in der Karte und optional eine abweichende Reihenfolge für die Legende festgelegt werden. Die Klassifizierungsreihenfolge ist die Reihenfolge, in der der Mapserver für ein Objekt überprüft, in welche Klasse es fällt. Es ist keine Zeichenreihenfolge. Um zu bestimmen, in welcher Reihenfolge Objekte in der Karte gezeichnet werden, muss im Data-Feld ein ORDER BY-Ausdruck verwendet werden."></span>
					</td>
					<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3"><i style="padding: 6px" class="fa fa-trash" aria-hidden="true"></i></td>
		<!--			<td style="border-left:1px solid #C3C7C3; border-bottom:1px solid #C3C7C3">ändern</td>	-->
				</tr>
				</tbody>
			<?
			$last_classification = $this->classes[0]['classification'];
			for($i = 0; $i < count($this->classes); $i++){
				if($this->classes[$i]['classification'] != $last_classification){
					$last_classification = $this->classes[$i]['classification'];
					if($tr_color == 'gainsboro')$tr_color = '';
					else $tr_color = 'gainsboro';
					echo '<tbody>';
				}
				echo '
			<tr class="listen-tr" style="background-color:'.$tr_color.'" onclick="expand_classes(this);">
				<td >
					<input type="checkbox" name="class_id['.$this->classes[$i]['class_id'].']" value="'.$this->classes[$i]['class_id'].'">
				</td>
				<td >
					<a href="index.php?go=Style_Label_Editor&selected_layer_id=' . $this->formvars['selected_layer_id'] . '&csrf_token=' . $_SESSION['csrf_token'] . '&class_id=' . $this->classes[$i]['class_id'] . '">
						<img src="' . TEMPPATH_REL . $this->getlegendimage($this->layerdata, $this->classes[$i], NULL) . '">
					</a>
				</td>
				<td >
					<input type="text" size="6" name="new_class_id['.$this->classes[$i]['class_id'].']" value="'.$this->classes[$i]['class_id'].'">					
				</td>'; ?>
				<td >
					<textarea rows="1" cols="12" style="min-width: 128px; width: 100%" name="name[<?php echo $this->classes[$i]['class_id']; ?>]"><?php echo $this->classes[$i]['name']; ?></textarea>
				</td><?php
				foreach ($supportedLanguages as $language) {
					if ($language != 'german') { ?>
						<td >
							<input size="12" type="text" name="name_<?php echo $language; ?>[<?php echo $this->classes[$i]['class_id']; ?>]" value="<?php echo $this->classes[$i]['Name_' . $language]; ?>">
						</td><?php
					}
				} ?>
				<td >
					<textarea name="expression[<?php echo $this->classes[$i]['class_id']; ?>]" cols="28" rows="3" style="min-width: 196px; width: 100%"><?php echo $this->classes[$i]['expression']; ?></textarea>
				</td>
				<td >
					<textarea name="text[<?php echo $this->classes[$i]['class_id']; ?>]" cols="18" rows="3"><?php echo $this->classes[$i]['text']; ?></textarea>
				</td>
				<td class="classification_td" >
					<input type="text" name="classification[<?php echo $this->classes[$i]['class_id']; ?>]" size="18" value="<?php echo $this->classes[$i]['classification']; ?>">
				</td>
				<td >
					<table cellpadding="0" cellspacing="2">
						<tr>
							<td colspan="4">
								<? echo $strImagefile; ?>:
								<input type="text" name="legendgraphic[<?php echo $this->classes[$i]['class_id']; ?>]" size="19" value="<?php echo $this->classes[$i]['legendgraphic']; ?>">
							</td>
						</tr>
						<tr>
							<td>
								<? echo $strWidth; ?>:&nbsp;
							</td>
							<td>
								<input size="1" type="text" name="legendimagewidth[<?php echo $this->classes[$i]['class_id']; ?>]" value="<?php echo $this->classes[$i]['legendimagewidth']; ?>">
							</td>
							<td>
								<? echo $strHeight; ?>:&nbsp;
							</td>
							<td>
								<input size="1" type="text" name="legendimageheight[<?php echo $this->classes[$i]['class_id']; ?>]" value="<?php echo $this->classes[$i]['legendimageheight']; ?>">
							</td>
						</tr>
					</table>
				</td>
				<td align="left" >
					<table cellpadding="0" cellspacing="2">
						<tr>
							<td>
								<?php echo $strMap; ?>:&nbsp;
							</td>
							<td>
								<input size="3" type="text" name="order[<?php echo $this->classes[$i]['class_id']; ?>]" value="<?php echo $this->classes[$i]['drawingorder']; ?>">
							</td>
						</tr>
							<td>
								<?php echo $strLegend; ?>:&nbsp;
							</td>
							<td>
								<input size="3" type="text" name="classlegendorder[<?php echo $this->classes[$i]['class_id']; ?>]" value="<?php echo $this->classes[$i]['legendorder']; ?>">
							</td>
						</tr>
					</table>
				</td>				
				<td align="center" >
					<? if($this->layerdata['editable']){ ?>
					<a href="javascript:Bestaetigung('index.php?go=Klasseneditor_Klasse_Löschen&class_id=<?php echo $this->classes[$i]['class_id']; ?>&selected_layer_id=<?php echo $this->formvars['selected_layer_id']; ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>',	'<?php echo $this->strDeleteWarningMessage; ?>');" title="<? echo $this->strDelete; ?>">
						<i style="padding: 6px" class="fa fa-trash" aria-hidden="true"></i>
					</a>
					<? } ?>
				</td>
			</tr><?php

				if ($this->classes[$i]['classification'] != $this->classes[$i+1]['classification']){
					echo '</tbody>';
				}

			}
			if($this->layerdata['editable']){
			?>
			<tr>
				<td  colspan="10">
					<input type="checkbox" style="vertical-align: center" onclick="selectall(this);">
					<a href="index.php?go=Klasseneditor_Klasse_Hinzufügen&selected_layer_id=<? echo $this->formvars['selected_layer_id'] ?>&csrf_token=<? echo $_SESSION['csrf_token']; ?>" title="<? echo $strAddClass; ?>">
						<i style="padding: 6px" class="fa fa-plus buttonlink" aria-hidden="true"></i>
					</a>
					<a href="javascript:void(0);" onclick="toggleAutoClassForm();" class="buttonlink" style="margin-left: 10px; padding: 6px; line-height: 13px;" title="<? echo $strAddAutoClasses; ?>">AUTO</a>
					<a href="javascript:void(0);" onclick="checkClassCompleteness();" class="buttonlink" style="margin-left: 10px; padding: 6px; line-height: 13px;" title="<? echo $strCheckClassCompleteness; ?>">Check</a>
				</td>
				<td colspan="2" align="right">
					<a href="javascript:void(0);" onclick="delete_selected();" title="<? echo $this->strDelete; ?>">
						<i style="padding: 6px" class="fa fa-trash" aria-hidden="true"></i>
					</a>
				</td>
			</tr>
			<tr id="autoClassForm" style="display:none">
				<td  colspan="10">
					<div>
						<table>
							<tr>
								<td colspan="3" class="fett"><? echo $strAddAutoClasses; ?></td>
							</tr>
							<tr>
								<td>Methode:</td>
								<td>
									<select name="classification_method" onchange="updateAutoClassesForm();">
										<option value="1">für jeden Wert eine Klasse</option>
										<option value="2">gleiche Klassengrösse</option>
										<option value="3">gleiche Anzahl Klassenmitglieder</option>
										<!--option value="4">Clustering nach Jenk, Initialisierung mit Histogramm-Maxima</option-->
										<option value="5">Jenks-Caspall-Algorithmus</option>
									</select> <span title="Pflichtfeld">*</span>
								</td>
							</tr>
							<tr id="tr_num_classes" style="display:none">
								<td>Anzahl Klassen:</td>
								<td>
									<input type="text" name="num_classes" value="5"> <span title="Pflichtfeld">*</span>
								</td>
							</tr>
							<tr id="tr_color" style="display:none">
								<td>Farbe:</td>
								<td>
									<input type="text" name="classification_color" value="0 100 180"> <span title="Pflichtfeld">*</span>
								</td>
							</tr>
							<tr>
								<td>Attribut:</td>
								<td>
									<input type="text" name="classification_column" value=""> <span title="Pflichtfeld">*</span>
								</td>
							</tr>
							<tr>
								<td>Klassifizierung:</td>
								<td>
									<? echo $this->get_layer_params_form(NULL, $this->formvars['selected_layer_id'], 'classification', false) ?: '<input type="text" name="classification_name" value="">'; ?>
								</td>
							</tr>
							<tr>
								<td colspan="2" align="center">
									<input type="button" name="dummy" value="Klassen erzeugen" onclick="submitWithValue('GUI','go_plus','Autoklassen_Hinzufügen')">
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
			<? } ?>
		</table>
		</td>
		<td valign="top">
			<a style="float: right; margin-top: -50px; margin-right: 10px;" href="javascript:window.scrollTo(0, document.body.scrollHeight);"	title="nach unten">
				<i class="fa fa-arrow-down hover-border" aria-hidden="true"></i>
			</a>
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr> 
		<td align="center">
			<input type="hidden" name="go_plus" id="go_plus" value="">
		<? if ($this->formvars['selected_layer_id'] > 0) { ?>
			<? if($this->layerdata['editable']){ ?>
			<input id="layer_formular_submit_button" type="button" name="dummy" value="<?php echo $strButtonSave; ?>" onclick="submitWithValue('GUI','go_plus','Speichern')">
			<?
			}
		 } ?>
		</td>
		<td valign="top">
			<a style="float: right; margin-right: 10px;" href="javascript:window.scrollTo(0, 0);"	title="nach oben">
				<i class="fa fa-arrow-up hover-border" aria-hidden="true"></i>
			</a>
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
</table>

<? } ?>

<input type="hidden" name="go" value="Klasseneditor">
