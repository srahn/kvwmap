<?
	if (value_of($this->formvars, 'printversion') == '') { ?>
		<div id="dataset_operations">
			<?
				if ($layer['connectiontype'] == 6 AND $this->new_entry != true AND $layer['layer_id'] > 0){ ?>
					<table border="0" cellspacing="4" cellpadding="0" class="button_background" style="box-shadow: none; border: 1px solid #bbb">
						<tr>
							<td colspan="2"><?php $maxRows = ($this->formvars['anzahl'] > MAXQUERYROWS ? $this->formvars['anzahl'] : MAXQUERYROWS); ?>
								<i><? echo $layer['name']; ?></i>:
								<a href="javascript:selectall(<? echo $layer['layer_id'] . ($template == 'generic_layer_editor_doc_raster.php'? ', true' : ''); ?>);">
									<span id="selectDatasetsLinkText_<? echo $layer['layer_id']; ?>"><?
									if ($layer['count'] > $maxRows) {
										echo $strSelectAllShown;
									} else {
										echo $strSelectAll;
									} ?>
								</span>
								<span id="deselectDatasetsLinkText_<? echo $layer['layer_id']; ?>" class="hidden"><?
									if ($layer['count'] > $maxRows) {
										echo $strDeselectAllShown;
									} else {
										echo $strDeselectAll;
									} ?>
								</span>
								</a>
							</td>
						</tr>
						<tr>
							<td style="padding: 5 10 0 0;"><?
								$numSearchResultsText = $layer['count']; ?>
								<input type="radio"
									id="all_<? echo $layer['layer_id']; ?>_1"
									name="all_<? echo $layer['layer_id']; ?>"
									onchange="update_buttons(this.value, <? echo $layer['layer_id']; ?>);"
									value=""
									checked="true"
								>
								<label for="all_<? echo $layer['layer_id']; ?>_1"><? echo $strSelectedDatasets; ?></label> (<label id="selected_count_<? echo $layer['layer_id']; ?>">0</label>)
								<br>
								<input type="radio"
									id="all_<? echo $layer['layer_id']; ?>_2"
									name="all_<? echo $layer['layer_id']; ?>"
									onchange="update_buttons(this.value, <? echo $layer['layer_id']; ?>);"
									value="true"
								>
								<label for="all_<? echo $layer['layer_id']; ?>_2"><? echo $strAllDatasets . ' (' . $numSearchResultsText . ')'; ?></label>
							</td>
							<td>
								<table cellspacing="0" cellpadding="0">
									<tr><?
										if ($this->formvars['go'] == 'Zwischenablage' OR $this->formvars['go'] == 'gemerkte_Datensaetze_anzeigen'){ ?>
											<td>
												<a title="<? echo $strDontRememberDataset; ?>" href="javascript:remove_from_clipboard(<? echo $layer['layer_id']; ?>);">
													<div class="button nicht_mehr_merken">
														<img	src="<? echo GRAPHICSPATH.'leer.gif'; ?>">
													</div>
												</a>
											</td><?
										}
										else { ?>
											<td id="merk_link_<? echo $layer['layer_id']; ?>">
												<a title="<? echo $strRemember; ?>" href="javascript:add_to_clipboard(<? echo $layer['layer_id']; ?>);">
													<div class="button merken"><img	src="<? echo GRAPHICSPATH.'leer.gif'; ?>"></div>
												</a>
											</td><?
										}
										if ($layer['privileg'] == '2') { ?>
											<td id="delete_link_<? echo $layer['layer_id']; ?>">
												<a title="<? echo $strdelete; ?>" href="javascript:delete_datasets(<?php echo $layer['layer_id']; ?>);">
												<div class="button datensatz_loeschen">
													<img	src="<? echo GRAPHICSPATH.'leer.gif'; ?>">
												</div>
											</td><?
										}
										if ($layer['export_privileg'] != 0) { ?>
											<td>
												<a title="<? echo $strExport; ?>" href="javascript:daten_export(<?php echo $layer['layer_id']; ?>, <? echo $layer['count']; ?>);">
													<div class="button datensatz_exportieren"><img	src="<? echo GRAPHICSPATH.'leer.gif'; ?>"></div>
												</a>
											</td><?
										}
										if ($layer['layouts']) { ?>
											<td id="print_link_<? echo $layer['layer_id']; ?>">
												<a title="<? echo $strPrint; ?>" href="javascript:print_data(<?php echo $layer['layer_id']; ?>);">
													<div class="button drucken"><img	src="<? echo GRAPHICSPATH.'leer.gif'; ?>"></div>
												</a>
											</td><?
										}
										if ($privileg != '') { ?>
											<td id="zoom_link_<? echo $layer['layer_id']; ?>" style="padding: 0 0 0 15px">
												<a
													title="<? echo $strMapZoom.$strAndHide; ?>"
													href="javascript:zoomto_datasets(<?php echo $layer['layer_id']; ?>, '<? echo $geom_tablename; ?>', '<? echo $columnname; ?>');"
												><div class="button zoom_select"><img src="<? echo GRAPHICSPATH.'leer.gif'; ?>"></div>
												</a>
											</td>										
											<td id="zoom_link_<? echo $layer['layer_id']; ?>" style="padding: 0 0 0 15px">
												<a
													title="<? echo $strMapZoom.$strAndHighlight; ?>"
													href="javascript:zoomto_datasets(<?php echo $layer['layer_id']; ?>, '<? echo $geom_tablename; ?>', '<? echo $columnname; ?>', 'false');"
												><div class="button zoom_highlight"><img src="<? echo GRAPHICSPATH.'leer.gif'; ?>"></div>
												</a>
											</td>
											<td id="classify_link_<? echo $layer['layer_id']; ?>" style="padding: 0 5px 0 0">
												<select style="width: 130px" name="klass_<?php echo $layer['layer_id']; ?>">
													<option value=""><? echo $strClassify; ?>:</option><?
													for($j = 0; $j < count($layer['attributes']['name']); $j++){
														if ($layer['attributes']['name'][$j] != $layer['attributes']['the_geom']) {
															echo '<option value="'.$layer['attributes']['name'][$j].'">'.$layer['attributes']['alias'][$j].'</option>';
														}
													} ?>
												</select>
											</td><?
										} ?>
									</tr>
								</table>
							</td>
						</tr>
						<tr style="display:none">
							<td height="23" colspan="3">
								&nbsp;&nbsp;&bull;&nbsp;<a href="javascript:showcharts(<?php echo $layer['layer_id']; ?>);"><? echo $strCreateChart; ?></a>
							</td>
						</tr>
						<tr id="charts_<?php echo $layer['layer_id']; ?>" style="display:none">
							<td></td>
							<td>
								<table>
									<tr>
										<td colspan="2">
											&nbsp;&nbsp;<select name="charttype_<?php echo $layer['layer_id']; ?>" onchange="change_charttype(<?php echo $layer['layer_id']; ?>);">
												<option value="bar">Balkendiagramm</option>
												<option value="mirrorbar">doppeltes Balkendiagramm</option>
												<option value="circle">Kreisdiagramm</option>
											</select>
										</td>
									</tr>
									<tr>
										<td>
											&nbsp;&nbsp;Beschriftung:
										</td>
										<td>
											<select style="width:133px" id="" name="chartlabel_<?php echo $layer['layer_id']; ?>" ><?
												for ($j = 0; $j < count($layer['attributes']['name']); $j++){
													if ($layer['attributes']['name'][$j] != $layer['attributes']['the_geom']){
														echo '<option value="'.$layer['attributes']['name'][$j].'">'.$layer['attributes']['alias'][$j].'</option>';
													}
												}
												?>
											</select>
										</td>
									</tr>
									<tr>
										<td>
											&nbsp;&nbsp;Wert:
										</td>
										<td>
											<select style="width:133px" name="chartvalue_<?php echo $layer['layer_id']; ?>" onchange="create_chart(<?php echo $layer['layer_id']; ?>);">
												<option value="">--- Bitte Wählen ---</option><?
												for ($j = 0; $j < count($layer['attributes']['name']); $j++){
													if($layer['attributes']['name'][$j] != $layer['attributes']['the_geom']){
														echo '<option value="'.$layer['attributes']['name'][$j].'">'.$layer['attributes']['alias'][$j].'</option>';
													}
												} ?>
											</select>
										</td>
									</tr>
									<tr id="split_<?php echo $layer['layer_id']; ?>" style="display:none">
										<td>
											&nbsp;&nbsp;Trenn-Attribut:
										</td>
										<td>
											<select style="width:133px" name="chartsplit_<?php echo $layer['layer_id']; ?>" onchange="create_chart(<?php echo $layer['layer_id']; ?>);">
												<option value="">--- Bitte Wählen ---</option><?
												for ($j = 0; $j < count($layer['attributes']['name']); $j++){
													if($layer['attributes']['name'][$j] != $layer['attributes']['the_geom']){
														echo '<option value="'.$layer['attributes']['name'][$j].'">'.$layer['attributes']['alias'][$j].'</option>';
													}
												} ?>
											</select>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table><?
				} ?>
		</div><?
	}
?>