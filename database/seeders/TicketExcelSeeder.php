<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TicketExcelSeeder extends Seeder
{
    public function run()
    {
        $filePath = base_path('Fallas e Incidencias Soporte Tecnico 2026.xlsx');
        
        if (!file_exists($filePath)) {
            $this->command->error("El archivo Excel no se encuentra en la raíz del proyecto.");
            return;
        }

        $spreadsheet = IOFactory::load($filePath);
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'];

        foreach ($meses as $mes) {
            $sheet = $spreadsheet->getSheetByName($mes);
            if (!$sheet) continue;

            $highestRow = $sheet->getHighestRow();
            
            for ($row = 3; $row <= $highestRow; $row++) {
                $numTicket = $sheet->getCell("A{$row}")->getValue();
                
                if (empty($numTicket)) continue;

                $nombreCompleto = $sheet->getCell("D{$row}")->getValue() ?? 'Usuario General';
                $nombreCompleto = $this->limpiarTexto($nombreCompleto);
                
                $partesNombre = explode(' ', trim($nombreCompleto), 2);
                $nombres = $partesNombre[0];
                $apellidos = $partesNombre[1] ?? ' ';

                $falla = $sheet->getCell("F{$row}")->getValue() ?? 'Sin descripción';
                $falla = $this->limpiarTexto($falla);
                
                $estatusExcel = trim($sheet->getCell("G{$row}")->getValue());
                
                $estado = 'Abierto';
                if (strtoupper($estatusExcel) === 'RESUELTO') {
                    $estado = 'Cerrado';
                } elseif (strtoupper($estatusExcel) === 'NO RESUELTO' || strtoupper($estatusExcel) === 'EN PROCESO') {
                    $estado = 'Pendiente';
                }

                // Analizamos la falla para asignar una categoría válida
                $fallaTexto = strtolower($falla);
                $categoria = 'Software'; 

                if (str_contains($fallaTexto, 'impresora') || str_contains($fallaTexto, 'teclado') || 
                    str_contains($fallaTexto, 'raton') || str_contains($fallaTexto, 'monitor') || 
                    str_contains($fallaTexto, 'equipo') || str_contains($fallaTexto, 'pantalla') ||
                    str_contains($fallaTexto, 'cable') || str_contains($fallaTexto, 'corriente')) {
                    $categoria = 'Hardware';
                }

                $tecnico = $sheet->getCell("H{$row}")->getValue() ?? 'Por Asignar';
                $tecnico = $this->limpiarTexto($tecnico);

                Ticket::create([
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'correo' => strtolower(str_replace(' ', '', $nombres)) . '@upe.edu.ve',
                    'departamento' => $this->limpiarTexto($sheet->getCell("E{$row}")->getValue() ?? 'General'),
                    'categoria' => $categoria,
                    'titulo' => substr($falla, 0, 50) . '...',
                    'descripcion' => $falla,
                    'estado' => $estado,
                    'tecnico' => $tecnico,
                ]);
            }
        }

        $this->command->info("¡Todos los tickets del Excel fueron importados con éxito!");
    }

    // Función auxiliar para purificar caracteres especiales problemáticos de Excel
    private function limpiarTexto($texto) {
        if (is_null($texto)) return '';
        
        // Reemplaza comillas curvas/tipográficas por normales
        $buscar = [chr(147), chr(148), chr(151), '“', '”', '‘', '’'];
        $reemplazar = ['"', '"', '-', '"', '"', "'", "'"];
        $texto = str_replace($buscar, $reemplazar, $texto);
        
        // Forzar conversión limpia a UTF-8 ignorando bytes corruptos
        return iconv('UTF-8', 'UTF-8//IGNORE', $texto);
    }
}