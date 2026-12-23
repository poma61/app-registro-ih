<?php

namespace App\Utils;

use App\Models\IHMember;

class GenerateCode
{
    public static function getCode(): string
    {
        // 1. Buscamos el último registro creado
        // Usamos latest('id') para obtener el último insertado
      $lastRecord = IHMember::withTrashed()->latest('id')->first();

        // 2. Si no hay registros, iniciamos con el primero
        if (! $lastRecord) {
            return 'IH-10286';
        }

        // 3. Obtenemos el código actual (ej: "IH-10009")
        $lastCode = $lastRecord->codigo_persona;

        // 4. Extraemos la parte numérica
        // Asumimos que el prefijo "IH-" tiene 3 caracteres, así que cortamos desde el índice 3
        $number = (int) substr($lastCode, 3);

        // 5. Incrementamos el número
        $newNumber = $number + 1;

        // 6. Formateamos y retornamos (IH- + número)
        // str_pad asegura que si el número es 9, salga 00009 (opcional, según tu gusto)
        // En tu ejemplo era 10009, así que simplemente concatenamos si siempre será de 5 dígitos
        return 'IH-' . $newNumber;
    }
}
