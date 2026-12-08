#!/bin/bash

if [ "$1" = "delete" ] ; then
	DELETE_SCHEMA="true"
fi

#############
# functions

get_xml_value() {
	local file="$1"
	local element="$2"
	sed -n "s:.*<$element>\(.*\)</$element>.*:\1:p" "$file" | head -n 1
}

extract_zip_files() {
	if [ ! "$(ls -A ${IMPORT_PATH})" ] ; then
		if [ "$(ls -A $DATA_PATH)" ] ; then
			cd $DATA_PATH
			find ${DATA_PATH} -iname '*.zip' | sort | while read ZIP_FILE ; do			
				if [ ! "${UNZIP_PASSWORD}" = "" ] ; then
					log "unzip -P ${UNZIP_PASSWORD} ${ZIP_FILE} -d ${IMPORT_PATH}"
					unzip -o -P $UNZIP_PASSWORD $ZIP_FILE -d $IMPORT_PATH/$(basename "${ZIP_FILE}") >> ${LOG_PATH}/${LOG_FILE} 2> ${LOG_PATH}/${ERROR_FILE}
				else
				  log "unzip ${ZIP_FILE} -d ${IMPORT_PATH}"
					unzip -o $ZIP_FILE -d $IMPORT_PATH/$(basename "${ZIP_FILE}") >> ${LOG_PATH}/${LOG_FILE} 2> ${LOG_PATH}/${ERROR_FILE}
				fi
				find $IMPORT_PATH -iname '*.xml.gz' | sort | while read GZ_FILE ; do
					GZ_FILE_=${GZ_FILE// /_} # ersetzt Leerzeichen durch _ in Dateiname
					if [ ! "$GZ_FILE" = "$GZ_FILE_" ] ; then
						log "Benenne Datei: ${GZ_FILE} um in ${GZ_FILE_}"
						mv "$GZ_FILE" "$GZ_FILE_"
						GZ_FILE="$GZ_FILE_"
					fi
					log "Extrahiere: ${GZ_FILE}"
					gunzip $GZ_FILE
				done
				rm $ZIP_FILE
			done
			find ${DATA_PATH} -iname '*.xml.gz' | sort | while read GZ_FILE ; do
				GZ_FILE_=${GZ_FILE// /_} # ersetzt Leerzeichen durch _ in Dateiname
				if [ ! "$GZ_FILE" = "$GZ_FILE_" ] ; then
					log "Benenne Datei: ${GZ_FILE} um in ${GZ_FILE_}"
					mv "$GZ_FILE" "$GZ_FILE_"
					GZ_FILE="$GZ_FILE_"
				fi
				mv $GZ_FILE $IMPORT_PATH
				log "Extrahiere: ${GZ_FILE}"
				BASENAME_GZ=$(basename "${GZ_FILE}")
				gunzip $IMPORT_PATH/$BASENAME_GZ
			done			
		else
			log "Dateieingangsverzeichnis: ${DATA_PATH} ist leer."
		fi
	fi
}

convert_nas_files() {
	if [ "$(ls -A ${IMPORT_PATH})" ] ; then
		NAS_FILES_CONVERTED=false
		while read NAS_FILE ; do
			NAS_FILES_CONVERTED=true
			NAS_FILE_=${NAS_FILE// /_} # ersetzt Leerzeichen durch _ in Dateiname
			if [ ! "$NAS_FILE" = "$NAS_FILE_" ] ; then
				log "Benenne Datei ${NAS_FILE} um in ${NAS_FILE_}"
				mv $NAS_FILE $NAS_FILE_
				$NAS_FILE=$NAS_FILE_
			fi
			NAS_FILE_C=${NAS_FILE//${WWW_PATH}/${WWW_PATH_C}}
			NAS_DIR=$(dirname "${NAS_FILE}")
			NAS_FILENAME=${NAS_FILE##*/}
			NAS_BASENAME=${NAS_FILENAME%.*}
			SQL_FILE="${NAS_DIR}/${NAS_BASENAME}.sql"
			SQL_FILE_C=${SQL_FILE//${WWW_PATH}/${WWW_PATH_C}}
			GFS_FILE="${NAS_DIR}/${NAS_BASENAME}.gfs"

			DATUM=$(get_xml_value "$NAS_FILE" "datum")
			PORTION=$(get_xml_value "$NAS_FILE" "laufendeNummerVonGesamtzahl")
			GESAMT=$(get_xml_value "$NAS_FILE" "gesamtzahl")
			ABGABEART=$(get_xml_value "$NAS_FILE" "letzteAbgabeArt")
			PROFIL=$(get_xml_value "$NAS_FILE" "profilkennung")
			BEGINN=$(get_xml_value "$NAS_FILE" "abgabeintervallBeginn")
			ENDE=$(get_xml_value "$NAS_FILE" "abgabeintervallEnde")
			
			if [ "${CONTAINER_RUN}" = "true" ] ; then
				check_dublicate=`PGPASSWORD=$POSTGRES_PASSWORD psql -q -t -h $POSTGRES_HOST -U $POSTGRES_USER -c "SELECT count(*) FROM ${POSTGRES_SCHEMA}.import WHERE datei = '${NAS_FILENAME}' AND status='eingelesen';" $POSTGRES_DBNAME 2>> ${LOG_PATH}/${ERROR_FILE}`
			else
				check_dublicate=`docker exec -e PGPASSWORD=$POSTGRES_PASSWORD $PGSQL_CONTAINER psql -q -t -U $POSTGRES_USER -c "SELECT count(*) FROM ${POSTGRES_SCHEMA}.import WHERE datei = '${NAS_FILENAME}' AND status='eingelesen';" $POSTGRES_DBNAME 2>> ${LOG_PATH}/${ERROR_FILE}`
			fi

			if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
				err "Fehler beim Abfragen der import-Tabelle."
				head -n 30 ${LOG_PATH}/${ERROR_FILE}
				break
			else
				if [ ! "${DELETE_SCHEMA}" = "true" ] && [ ! $check_dublicate = 0 ] ; then
					log "Die NAS-Datei ${NAS_FILENAME} wurde bereits eingelesen"
					break
				else
					log "ogr2ogr konvertiert Datei: ${NAS_FILE}"
				fi
			fi

			if [ "${CONTAINER_RUN}" = "true" ] ; then
				${OGR_BINPATH}/ogr2ogr -f PGDump -append -a_srs EPSG:${EPSG_CODE} -nlt CONVERT_TO_LINEAR -lco DIM=2 -lco SCHEMA=${POSTGRES_SCHEMA} -lco CREATE_SCHEMA=OFF -lco CREATE_TABLE=OFF --config PG_USE_COPY YES --config NAS_GFS_TEMPLATE "$SCRIPT_PATH/$GFS_TEMPLATE" --config NAS_NO_RELATION_LAYER YES ${SQL_FILE} ${NAS_FILE} >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
			else
				docker exec $GDAL_CONTAINER ogr2ogr -f PGDump -append -a_srs EPSG:${EPSG_CODE} -nlt CONVERT_TO_LINEAR -lco DIM=2 -lco SCHEMA=${POSTGRES_SCHEMA} -lco CREATE_SCHEMA=OFF -lco CREATE_TABLE=OFF --config PG_USE_COPY YES --config NAS_SKIP_CORRUPTED_FEATURES YES --config NAS_GFS_TEMPLATE "$SCRIPT_PATH_C/$GFS_TEMPLATE" --config NAS_NO_RELATION_LAYER YES ${SQL_FILE_C} ${NAS_FILE_C} >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
			fi
		
			#/usr/local/gdal/bin/ogr2ogr -f PGDump -append -a_srs EPSG:25833 -nlt CONVERT_TO_LINEAR -lco SCHEMA=alkis -lco CREATE_SCHEMA=OFF -lco CREATE_TABLE=OFF --config PG_USE_COPY YES --config NAS_GFS_TEMPLATE "../config/alkis-schema.gfs" --config NAS_NO_RELATION_LAYER YES /var/www/data/alkis/ff/import/NAS/nba_landmv_lro_160112_1207von2024_288000_5986000.sql /var/www/data/alkis/ff/import/NAS/nba_landmv_lro_160112_1207von2024_288000_5986000.xml

			# Beispiel für Import eines Bestandsdatenauszuges
			# ogr2ogr -f "PostgreSQL" PG:"dbname=kvwmapsp user=kvwmap host=pgsql" /var/www/data/alkis/ff/import/auszuege/248137_0_ergb_0000IQAU.xml -progress -skipfailures -overwrite -lco GEOMETRY_NAME=geom -lco FID=ogc_fid -lco SCHEMA=alkis_auszug -nlt PROMOTE_TO_MULTI -nlt CONVERT_TO_LINEAR -explodecollections -s_srs EPSG:25833 -t_srs EPSG:25833

			if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
				err "Fehler beim Konvertieren der Datei: ${NAS_FILE}."
				head -n 30 ${LOG_PATH}/${ERROR_FILE}
				break
			else
				if [ ! -f "${IMPORT_PATH}/import_transaction.sql" ] ; then
					echo "BEGIN; SET search_path = ${POSTGRES_SCHEMA},public;" > ${IMPORT_PATH}/import_transaction.sql
					if [ "${DELETE_SCHEMA}" = "true" ] ; then
						echo "SELECT ${POSTGRES_SCHEMA}.delete_object_tables();" >> ${IMPORT_PATH}/import_transaction.sql
					fi
				fi
				sed -i -e "s/BEGIN;//g" -e "s/END;//g" -e "s/COMMIT;//g" ${SQL_FILE}
				sed -i -e "s/\"\"/\"objektkoordinaten\"/g" ${SQL_FILE}		# OGR Bug-Workaround
				cat ${SQL_FILE} >> ${IMPORT_PATH}/import_transaction.sql
				echo "INSERT INTO ${POSTGRES_SCHEMA}.import (
								datei,
								status,
								portion_datum,
								portion_nummer,
								portion_gesamtzahl,
								letzte_abgabeart,
								profilkennung,
								abgabeintervall_beginn,
								abgabeintervall_ende
						) VALUES (
								'${NAS_FILENAME}',
								'eingelesen',
								NULLIF('${DATUM}', '')::timestamp,
								NULLIF('${PORTION}', '')::integer,
								NULLIF('${GESAMT}', '')::integer,
								NULLIF('${ABGABEART}', '')::integer,
								NULLIF('${PROFIL}', ''),
								NULLIF('${BEGINN}', '')::timestamp,
								NULLIF('${ENDE}', '')::timestamp
						);" >> "${IMPORT_PATH}/import_transaction.sql"
				rm ${NAS_FILE}
				rm ${SQL_FILE}
				rm -f ${GFS_FILE}
				if [ ! "$(find ${IMPORT_PATH} -name "*.xml" -not -path "${IMPORT_PATH}/*/METADATA/*")" ] ; then		# nach der letzten NAS-Datei die Transaktionsdatei abschliessen
					echo "SELECT ${POSTGRES_SCHEMA}.delete_duplicates();" >> ${IMPORT_PATH}/import_transaction.sql
					echo "SELECT ${POSTGRES_SCHEMA}.execute_hist_operations();" >> ${IMPORT_PATH}/import_transaction.sql
					echo "END;COMMIT;" >> ${IMPORT_PATH}/import_transaction.sql
				fi
			fi
		done < <(find ${IMPORT_PATH} -iname "*.xml" -not -path "${IMPORT_PATH}/*/METADATA/*" | sort)
		if [ "$NAS_FILES_CONVERTED" = "false" ] && [ ! -f "${IMPORT_PATH}/import_transaction.sql" ]; then
			log "keine NAS-Dateien zum Konvertieren vorhanden"
			clear_import_folder
		fi
	else
		log "${IMPORT_PATH} ist leer"
	fi
}

execute_sql_transaction() {
	if [ ! "$(find ${IMPORT_PATH} -name "*.xml" -not -path "${IMPORT_PATH}/*/METADATA/*")" ] ; then
		# ogr2ogr read all xml files successfully
		if [ -f "${IMPORT_PATH}/import_transaction.sql" ] ; then
			# execute transaction sql file
			log "Lese Transaktionsdatei ein"
			
			if [ "${CONTAINER_RUN}" = "true" ] ; then
				PGPASSWORD=$POSTGRES_PASSWORD psql -h $POSTGRES_HOST -U $POSTGRES_USER -f ${IMPORT_PATH}/import_transaction.sql $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
			else
				docker exec -e PGPASSWORD=$POSTGRES_PASSWORD $PGSQL_CONTAINER psql -U $POSTGRES_USER -f ${IMPORT_PATH_C}/import_transaction.sql $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
			fi
			
			if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
				err "Fehler beim Einlesen der Transaktions-Datei: ${IMPORT_PATH}/import_transaction.sql."
				head -n 30 ${LOG_PATH}/${ERROR_FILE}
			else
				log "Einlesevorgang erfolgreich"
				clear_import_folder
				log "Post-Processing wird ausgeführt"
				
				if [ "${CONTAINER_RUN}" = "true" ] ; then
					PGPASSWORD=$POSTGRES_PASSWORD psql -h $POSTGRES_HOST -U $POSTGRES_USER -c "SELECT ${POSTGRES_SCHEMA}.postprocessing();" $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
				else
					docker exec -e PGPASSWORD=$POSTGRES_PASSWORD $PGSQL_CONTAINER psql -U $POSTGRES_USER -c "SELECT ${POSTGRES_SCHEMA}.postprocessing();" $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
				fi
				
				if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
					err "Fehler beim Ausführen der Post-Processing-Funktion : ${POSTGRES_SCHEMA}.postprocessing()"
					head -n 30 ${LOG_PATH}/${ERROR_FILE}
				else
					find ${POSTPROCESSING_PATH} -iname '*.sql' | sort |  while read PP_FILE ; do
						log "${PP_FILE} wird ausgeführt"
						PP_FILE_C=${PP_FILE//${WWW_PATH}/${WWW_PATH_C}}
						
						if [ "${CONTAINER_RUN}" = "true" ] ; then
							PGPASSWORD=$POSTGRES_PASSWORD psql -h $POSTGRES_HOST -U $POSTGRES_USER -f ${PP_FILE} $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
						else
							docker exec -e PGPASSWORD=$POSTGRES_PASSWORD $PGSQL_CONTAINER psql -U $POSTGRES_USER -f ${PP_FILE_C} $POSTGRES_DBNAME >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
						fi
						
						if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
							err "Fehler beim Ausführen der Post-Processing-Datei : ${PP_FILE}"
						else
							log "Post-Processing-Datei erfolgreich ausgeführt"
						fi
					done
					find ${POSTPROCESSING_PATH} -iname '*.sh' | sort |  while read PP_FILE ; do
						log "${PP_FILE} wird ausgeführt"
						"$PP_FILE" >> ${LOG_PATH}/${LOG_FILE} 2>> ${LOG_PATH}/${ERROR_FILE}
						if [ -n "$(grep -i 'Fehler\|FATAL' ${LOG_PATH}/${ERROR_FILE})" ] ; then
							err "Fehler beim Ausführen der Post-Processing-Datei : ${PP_FILE}"
						else
							log "Post-Processing-Datei erfolgreich ausgeführt"
						fi
					done
				fi				
			fi
		else
		  log "Datei import_transaction.sql existiert nicht."
		fi
	fi
}

clear_import_folder() {
	if [ ! "${IMPORT_PATH}" = "" ] ; then
		# import-Ordner leeren
		log "Leere Import-Ordner"
		rm -R ${IMPORT_PATH}/*
	fi
}

#LOG_LEVEL ... 0 nicht gelogged, 1 nur auf strout, 2 nur in datei, 3 stdout und datei
log() {
  if (( $LOG_LEVEL > 1 )) ; then
    echo -e "$(date): $1" >> ${LOG_PATH}/${LOG_FILE}
  fi

  if (( $LOG_LEVEL == 1 )) || (( $LOG_LEVEL == 3 )) ; then 
    echo -e $1
  fi
}

#LOG_LEVEL ... 0 nicht gelogged, 1 nur auf strout, 2 nur in datei, 3 stdout und datei
err() {
  if (( $LOG_LEVEL > 1 )) ; then
    echo -e `date`": $1" >> ${LOG_PATH}/${ERROR_FILE}
  fi

  if (( $LOG_LEVEL == 1 )) || (( $LOG_LEVEL == 3 )) ; then 
    echo -e $1
  fi
}

###############################
# Load and set config params
SCRIPT_PATH=$(dirname $(realpath $0))
CONFIG_PATH=$(realpath ${SCRIPT_PATH}/../config)
CONFIG_PHP=$(realpath ${SCRIPT_PATH}/../../../credentials.php)

if [ -e "${CONFIG_PATH}/config.sh" ] ; then
  source ${CONFIG_PATH}/config.sh
	
	if [ "$DATEN_ORDNER" = "" ] ; then
		DATEN_ORDNER="ff"
	fi
	
	## lokale Pfade
	WWW_PATH=$(realpath ${SCRIPT_PATH}/../../../../../)
	DATA_PATH="${WWW_PATH}/data/alkis/${DATEN_ORDNER}/eingang"
	IMPORT_PATH="${WWW_PATH}/data/alkis/${DATEN_ORDNER}/import"
	LOG_PATH="${WWW_PATH}/data/alkis/${DATEN_ORDNER}/logs"
	POSTPROCESSING_PATH="${WWW_PATH}/data/alkis/${DATEN_ORDNER}/postprocessing"
	
	## Pfade in den Containern
	WWW_PATH_C="/var/www"
	IMPORT_PATH_C="/var/www/data/alkis/${DATEN_ORDNER}/import"
	SCRIPT_PATH_C=${SCRIPT_PATH//${WWW_PATH}/${WWW_PATH_C}}
		
	if [ "$WWW_PATH_C" = "$WWW_PATH" ] ; then
		CONTAINER_RUN="true"
	fi	
	
	POSTGRES_HOST=$(grep "'POSTGRES_HOST'" $CONFIG_PHP | cut -d"'" -f4)
	POSTGRES_USER=$(grep "'POSTGRES_USER'" $CONFIG_PHP | cut -d"'" -f4)
	POSTGRES_PASSWORD=$(grep "'POSTGRES_PASSWORD'" $CONFIG_PHP | cut -d"'" -f4)
	POSTGRES_DBNAME=$(grep "'POSTGRES_DBNAME'" $CONFIG_PHP | cut -d"'" -f4)
	if [ "$POSTGRES_DBNAME" = "" ] ; then
		POSTGRES_DBNAME=$(grep "pgdbname=" $CONFIG_PHP | cut -d"'" -f2)
	fi
  log "Reset Error Datei: ${LOG_PATH}/${ERROR_FILE}"
  echo `date` > "${LOG_PATH}/${ERROR_FILE}"
	log "Reset Log Datei: ${LOG_PATH}/${LOG_FILE}"
  echo `date` > "${LOG_PATH}/${LOG_FILE}"
  log "Konfigurationsdatei: ${CONFIG_PATH}/config.sh gelesen."
	log "POSTGRES_HOST: ${POSTGRES_HOST}"
	log "POSTGRES_USER: ${POSTGRES_USER}"
	log "POSTGRES_USER: ${POSTGRES_USER}"
	log " Starte Import ALKIS-Daten mit Script import_nas.sh"
  log "Loglevel: ${LOG_LEVEL}"
else
  echo "Konfigurationsdatei: ${CONFIG_PATH}/config.sh existiert nicht."
  echo "Kopieren Sie ${CONFIG_PATH}/config-default.sh nach ${SCRIPT_PATH}/config/config.sh und passen die Parameter darin an."
	exit
fi

# ZIP-Dateien im eingang-Ordner in den import-Ordner auspacken
extract_zip_files

# NAS-Dateien im import-Ordner abarbeiten
convert_nas_files

# Transaktion ausführen
execute_sql_transaction


