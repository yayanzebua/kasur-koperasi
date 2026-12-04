<?php
/**
 * XlsxWriter - Lightweight PHP XLSX Generator (No Composer required)
 * Supports: cell styling, merges, column widths, row heights, fonts, fills, borders, number formats, IMAGES
 */
class XlsxWriter {

    private $sheets = [];
    private $sharedStrings = [];
    private $sharedStringIndex = 0;
    private $numberFormats = [];
    private $fonts = [];
    private $fills = [];
    private $borders = [];
    private $cellXfs = [];
    private $hasImages = false;

    public function __construct() {
        $this->fonts[]   = ['name'=>'Calibri','sz'=>11,'bold'=>false,'italic'=>false,'color'=>'000000','underline'=>false];
        $this->fills[]   = ['patternType'=>'none','fgColor'=>'FFFFFF'];
        $this->fills[]   = ['patternType'=>'gray125','fgColor'=>'FFFFFF'];
        $this->borders[] = ['left'=>'','right'=>'','top'=>'','bottom'=>'','diagonal'=>''];
        $this->cellXfs[] = ['fontId'=>0,'fillId'=>0,'borderId'=>0,'numFmtId'=>0,'applyFont'=>false,'applyFill'=>false,'applyBorder'=>false,'applyAlignment'=>false,'alignment'=>['horizontal'=>'','vertical'=>'','wrapText'=>false]];
    }

    public function addStyle(array $style): int {
        $font   = array_merge(['name'=>'Calibri','sz'=>11,'bold'=>false,'italic'=>false,'color'=>'000000','underline'=>false], $style['font'] ?? []);
        $fill   = array_merge(['patternType'=>'none','fgColor'=>'FFFFFF'], $style['fill'] ?? []);
        $border = array_merge(['left'=>'','right'=>'','top'=>'','bottom'=>'','diagonal'=>''], $style['border'] ?? []);
        $numFmt = $style['numFmt'] ?? null;
        $numFmtId = $numFmt ? $this->_addNumberFormat($numFmt) : 0;
        $alignment = array_merge(['horizontal'=>'','vertical'=>'','wrapText'=>false], $style['alignment'] ?? []);

        $fontId   = $this->_addFont($font);
        $fillId   = $this->_addFill($fill);
        $borderId = $this->_addBorder($border);

        $xf = ['fontId'=>$fontId,'fillId'=>$fillId,'borderId'=>$borderId,'numFmtId'=>$numFmtId,
               'applyFont'=>$fontId!==0,'applyFill'=>$fillId>1,'applyBorder'=>$borderId!==0,
               'applyAlignment'=>(bool)($alignment['horizontal']||$alignment['vertical']||$alignment['wrapText']),
               'alignment'=>$alignment];

        foreach ($this->cellXfs as $idx => $existing) {
            if ($existing === $xf) return $idx;
        }
        $this->cellXfs[] = $xf;
        return count($this->cellXfs)-1;
    }

    public function addSheet(string $name): int {
        $idx = count($this->sheets);
        $this->sheets[$idx] = ['name'=>$name,'cells'=>[],'merges'=>[],'colWidths'=>[],'rowHeights'=>[],'images'=>[]];
        return $idx;
    }

    public function setColumnWidth(int $sheet, int $col, float $width): void { $this->sheets[$sheet]['colWidths'][$col] = $width; }
    public function setRowHeight(int $sheet, int $row, float $height): void  { $this->sheets[$sheet]['rowHeights'][$row] = $height; }

    public function writeCell(int $sheet, int $row, int $col, $value, int $styleId = 0, string $type = 's'): void {
        if ($type === 's') {
            $ssIdx = $this->_addSharedString((string)$value);
            $this->sheets[$sheet]['cells'][$row][$col] = ['type'=>'s','value'=>$ssIdx,'styleId'=>$styleId];
        } else {
            $this->sheets[$sheet]['cells'][$row][$col] = ['type'=>$type,'value'=>$value,'styleId'=>$styleId];
        }
    }

    public function mergeCells(int $sheet, int $rowStart, int $colStart, int $rowEnd, int $colEnd): void {
        $this->sheets[$sheet]['merges'][] = [$rowStart,$colStart,$rowEnd,$colEnd];
    }

    public function addImage(int $sheet, int $row, int $col, string $imagePath, int $widthPx = 100, int $heightPx = 100, int $offsetX = 0, int $offsetY = 0): void {
        $this->sheets[$sheet]['images'][] = [
            'path' => $imagePath, 'row' => $row, 'col' => $col,
            'width' => $widthPx, 'height' => $heightPx, 'offX' => $offsetX, 'offY' => $offsetY
        ];
        $this->hasImages = true;
    }

    public function output(string $filename): void {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Cannot open temporary zip file.");
        }

        // Process images
        $drawingIdx = 1;
        $imageIdx = 1;
        $imageExtensions = [];

        foreach ($this->sheets as $i => &$sheet) {
            if (!empty($sheet['images'])) {
                $sheet['drawingId'] = $drawingIdx++;
                foreach ($sheet['images'] as &$img) {
                    $ext = strtolower(pathinfo($img['path'], PATHINFO_EXTENSION));
                    if ($ext === 'jpg') $ext = 'jpeg';
                    $imageExtensions[$ext] = true;
                    $img['imageId'] = $imageIdx;
                    $img['rId'] = 'rId' . $imageIdx;
                    $zip->addFile($img['path'], "xl/media/image{$imageIdx}.{$ext}");
                    $img['ext'] = $ext;
                    $imageIdx++;
                }
            }
        }

        $zip->addFromString('[Content_Types].xml', $this->_buildContentTypes(array_keys($imageExtensions)));
        $zip->addFromString('_rels/.rels', $this->_buildRels());
        $zip->addFromString('xl/workbook.xml', $this->_buildWorkbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->_buildWorkbookRels());
        $zip->addFromString('xl/sharedStrings.xml', $this->_buildSharedStrings());
        $zip->addFromString('xl/styles.xml', $this->_buildStyles());

        foreach ($this->sheets as $i => $sheet) {
            $zip->addFromString("xl/worksheets/sheet{$i}.xml", $this->_buildSheet($sheet));
            if (!empty($sheet['images'])) {
                $dId = (int)$sheet['drawingId'];
                $zip->addFromString("xl/worksheets/_rels/sheet{$i}.xml.rels", $this->_buildSheetRels($sheet));
                $zip->addFromString("xl/drawings/drawing{$dId}.xml", $this->_buildDrawing($sheet));
                $zip->addFromString("xl/drawings/_rels/drawing{$dId}.xml.rels", $this->_buildDrawingRels($sheet));
            }
        }

        $zip->close();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.rawurlencode($filename).'"');
        header('Content-Length: '.filesize($tempFile));
        header('Cache-Control: max-age=0');
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        readfile($tempFile);
        unlink($tempFile);
        exit;
    }

    private function _addSharedString(string $value): int {
        if (!isset($this->sharedStrings[$value])) { $this->sharedStrings[$value] = $this->sharedStringIndex++; }
        return $this->sharedStrings[$value];
    }
    private function _addFont(array $f): int  { foreach ($this->fonts   as $i=>$e) { if($e===$f)return $i; } $this->fonts[]=$f;   return count($this->fonts)-1; }
    private function _addFill(array $f): int  { foreach ($this->fills   as $i=>$e) { if($e===$f)return $i; } $this->fills[]=$f;   return count($this->fills)-1; }
    private function _addBorder(array $b): int{ foreach ($this->borders as $i=>$e) { if($e===$b)return $i; } $this->borders[]=$b; return count($this->borders)-1; }
    private function _addNumberFormat(string $fmt): int {
        foreach ($this->numberFormats as $id=>$f) { if($f===$fmt)return $id; }
        $id = 164+count($this->numberFormats);
        $this->numberFormats[$id] = $fmt;
        return $id;
    }
    private function _colName(int $col): string {
        $col++; $name='';
        while($col>0){$mod=($col-1)%26;$name=chr(65+$mod).$name;$col=intval(($col-$mod)/26);}
        return $name;
    }
    private function _cellRef(int $row, int $col): string { return $this->_colName($col).($row+1); }

    private function _buildContentTypes(array $imageExts): string {
        $sheets=''; foreach($this->sheets as $i=>$sheet) { 
            $sheets.="<Override PartName=\"/xl/worksheets/sheet{$i}.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>"; 
            if (!empty($sheet['images'])) {
                $dId = (int)$sheet['drawingId'];
                $sheets.="<Override PartName=\"/xl/drawings/drawing{$dId}.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.drawing+xml\"/>";
            }
        }
        $exts = '';
        foreach($imageExts as $ext) {
            $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
            $exts .= "<Default Extension=\"{$ext}\" ContentType=\"{$mime}\"/>";
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'.$exts.'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'.$sheets.'</Types>';
    }
    private function _buildRels(): string {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }
    private function _buildWorkbook(): string {
        $sheets=''; foreach($this->sheets as $i=>$sheet) { $sheets.="<sheet name=\"".htmlspecialchars($sheet['name'],ENT_QUOTES)."\" sheetId=\"".($i+1)."\" r:id=\"rId{$i}\"/>"; }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>'.$sheets.'</sheets></workbook>';
    }
    private function _buildWorkbookRels(): string {
        $rels=''; foreach($this->sheets as $i=>$_) { $rels.="<Relationship Id=\"rId{$i}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$i}.xml\"/>"; }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.$rels.'<Relationship Id="rIdSS" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/><Relationship Id="rIdST" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
    }
    private function _buildSharedStrings(): string {
        $count=count($this->sharedStrings); $si='';
        $strings=array_flip($this->sharedStrings); ksort($strings);
        foreach($strings as $str) { $si.='<si><t xml:space="preserve">'.htmlspecialchars($str,ENT_XML1|ENT_QUOTES,'UTF-8').'</t></si>'; }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.$count.'" uniqueCount="'.$count.'">'.$si.'</sst>';
    }
    private function _buildStyles(): string {
        $numFmtsXml='';
        foreach($this->numberFormats as $id=>$fmt) { $numFmtsXml.="<numFmt numFmtId=\"{$id}\" formatCode=\"".htmlspecialchars($fmt,ENT_QUOTES)."\"/>"; }
        $fontsXml='';
        foreach($this->fonts as $f) {
            $b=$f['bold']?'<b/>':''; $it=$f['italic']?'<i/>':''; $u=$f['underline']?'<u/>':'';
            $fontsXml.="<font><sz val=\"{$f['sz']}\"/><name val=\"{$f['name']}\"/><color rgb=\"FF{$f['color']}\"/>{$b}{$it}{$u}</font>";
        }
        $fillsXml='';
        foreach($this->fills as $f) {
            $fg=($f['patternType']!=='none'&&$f['fgColor']!=='FFFFFF')?"<fgColor rgb=\"FF{$f['fgColor']}\"/>":"";
            $fillsXml.="<fill><patternFill patternType=\"{$f['patternType']}\">{$fg}</patternFill></fill>";
        }
        $bordersXml='';
        foreach($this->borders as $b) {
            $sides=''; foreach(['left','right','top','bottom','diagonal'] as $side) {
                if(!empty($b[$side])) $sides.="<{$side} style=\"{$b[$side]}\"><color rgb=\"FF000000\"/></{$side}>";
                else $sides.="<{$side}/>";
            }
            $bordersXml.="<border>{$sides}</border>";
        }
        $xfsXml='';
        foreach($this->cellXfs as $xf) {
            $af=$xf['applyFont']?' applyFont="1"':''; $afl=$xf['applyFill']?' applyFill="1"':'';
            $ab=$xf['applyBorder']?' applyBorder="1"':''; $aa=$xf['applyAlignment']?' applyAlignment="1"':'';
            $aXml='';
            if($xf['applyAlignment']){
                $h=$xf['alignment']['horizontal']?" horizontal=\"{$xf['alignment']['horizontal']}\"":"";
                $v=$xf['alignment']['vertical']?" vertical=\"{$xf['alignment']['vertical']}\"":"";
                $w=$xf['alignment']['wrapText']?' wrapText="1"':'';
                $aXml="<alignment{$h}{$v}{$w}/>";
            }
            $xfsXml.="<xf numFmtId=\"{$xf['numFmtId']}\" fontId=\"{$xf['fontId']}\" fillId=\"{$xf['fillId']}\" borderId=\"{$xf['borderId']}\"{$af}{$afl}{$ab}{$aa}>{$aXml}</xf>";
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="'.count($this->numberFormats).'">'.$numFmtsXml.'</numFmts><fonts count="'.count($this->fonts).'">'.$fontsXml.'</fonts><fills count="'.count($this->fills).'">'.$fillsXml.'</fills><borders count="'.count($this->borders).'">'.$bordersXml.'</borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="'.count($this->cellXfs).'">'.$xfsXml.'</cellXfs></styleSheet>';
    }
    private function _buildSheet(array $sheet): string {
        $colsXml='';
        if(!empty($sheet['colWidths'])){
            $colsXml='<cols>';
            foreach($sheet['colWidths'] as $col=>$width){ $c=$col+1; $colsXml.="<col min=\"{$c}\" max=\"{$c}\" width=\"{$width}\" customWidth=\"1\"/>"; }
            $colsXml.='</cols>';
        }
        $sd='<sheetData>';
        foreach($sheet['cells'] as $rowIdx=>$cols){
            $ht=isset($sheet['rowHeights'][$rowIdx])?" ht=\"{$sheet['rowHeights'][$rowIdx]}\" customHeight=\"1\"":'';
            $sd.="<row r=\"".($rowIdx+1)."\"{$ht}>";
            foreach($cols as $colIdx=>$cell){
                $ref=$this->_cellRef($rowIdx,$colIdx);
                $s=$cell['styleId']>0?" s=\"{$cell['styleId']}\"":"";
                $t=$cell['type']==='s'?' t="s"':($cell['type']==='inlineStr'?' t="inlineStr"':'');
                $v=htmlspecialchars((string)$cell['value'],ENT_XML1|ENT_QUOTES,'UTF-8');
                $sd.="<c r=\"{$ref}\"{$s}{$t}><v>{$v}</v></c>";
            }
            $sd.="</row>";
        }
        $sd.='</sheetData>';
        $mergesXml='';
        if(!empty($sheet['merges'])){
            $mergesXml='<mergeCells count="'.count($sheet['merges']).'">';
            foreach($sheet['merges'] as $m){
                $from=$this->_cellRef($m[0],$m[1]); $to=$this->_cellRef($m[2],$m[3]);
                $mergesXml.="<mergeCell ref=\"{$from}:{$to}\"/>";
            }
            $mergesXml.='</mergeCells>';
        }
        
        $drawingXml = '';
        if (!empty($sheet['images'])) {
            $drawingXml = "<drawing r:id=\"rIdDrawing\"/>";
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'.$colsXml.$sd.$mergesXml.$drawingXml.'</worksheet>';
    }

    private function _buildSheetRels(array $sheet): string {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rIdDrawing" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing'.$sheet['drawingId'].'.xml"/></Relationships>';
    }

    private function _buildDrawing(array $sheet): string {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">';
        foreach($sheet['images'] as $idx => $img) {
            $cx = intval($img['width'] * 9525);
            $cy = intval($img['height'] * 9525);
            $offX = intval($img['offX'] * 9525);
            $offY = intval($img['offY'] * 9525);
            
            $xml .= '<xdr:oneCellAnchor>
                <xdr:from><xdr:col>'.$img['col'].'</xdr:col><xdr:colOff>'.$offX.'</xdr:colOff><xdr:row>'.$img['row'].'</xdr:row><xdr:rowOff>'.$offY.'</xdr:rowOff></xdr:from>
                <xdr:ext cx="'.$cx.'" cy="'.$cy.'"/>
                <xdr:pic>
                    <xdr:nvPicPr><xdr:cNvPr id="'.($idx+1).'" name="Picture '.($idx+1).'"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>
                    <xdr:blipFill><a:blip xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:embed="'.$img['rId'].'"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>
                    <xdr:spPr><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>
                </xdr:pic>
                <xdr:clientData/>
            </xdr:oneCellAnchor>';
        }
        $xml .= '</xdr:wsDr>';
        return $xml;
    }

    private function _buildDrawingRels(array $sheet): string {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach($sheet['images'] as $img) {
            $xml .= '<Relationship Id="'.$img['rId'].'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/image'.$img['imageId'].'.'.$img['ext'].'"/>';
        }
        $xml .= '</Relationships>';
        return $xml;
    }
}

