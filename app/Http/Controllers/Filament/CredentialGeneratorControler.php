<?php

namespace App\Http\Controllers\Filament;

use App\Http\Controllers\Controller;
use App\Models\IHMember;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Output\QRGdImageJPEG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;


class CredentialGeneratorControler extends Controller
{
    public function generate(string $uuid, string $format)
    {
        $miembro = IHMember::where('uuid', $uuid)->first();

        $rutaPlantillaFrontal = public_path('img-plantillas/territorio/frontal.png');
        $rutaFoto = Storage::disk('public')->path($miembro->foto_credencial_path);
        $rutaFuente = public_path('fonts/Roboto-Black.ttf');

        $managerFrontal = new ImageManager(Driver::class);
        $plantillaFrontal = $managerFrontal->read($rutaPlantillaFrontal);
        $foto = $managerFrontal->read($rutaFoto);

        $foto->resize(350, 350);


        $lienzoFrontal = $managerFrontal->create($plantillaFrontal->width(), $plantillaFrontal->height())->fill('fff');

        $lienzoFrontal->place($foto, 'top-left', 150, 240);

        $lienzoFrontal->place($plantillaFrontal, 'top-left', 0, 0);
        $nombre = Str::limit($miembro->nombres, 35, '');

        $centroX = intval($lienzoFrontal->width() / 2);
        $lienzoFrontal->text(Str::title($nombre), $centroX, 620, function ($font) use ($rutaFuente) {
            $font->file($rutaFuente);
            $font->size(32);
            $font->color('#d980f9');
            $font->align('center');
            $font->valign('top');
        });

        $apellidos = Str::limit($miembro->apellidos, 35, '');
        $lienzoFrontal->text(Str::title($apellidos), $centroX, 655, function ($font) use ($rutaFuente) {
            $font->file($rutaFuente);
            $font->size(32);
            $font->color('#d980f9');
            $font->align('center');
            $font->valign('top');
        });

        $format_ci = "C.I. " . $miembro->ci;
        $lienzoFrontal->text($format_ci, $centroX, 695, function ($font) use ($rutaFuente) {
            $font->file($rutaFuente);
            $font->size(32);
            $font->color('#5dd5f7');
            $font->align('center');
            $font->valign('top');
        });

        $nombreResponsable = Str::limit($miembro->nombre_responsable, 35, '');
        $lienzoFrontal->text(Str::title($nombreResponsable), $centroX, 868, function ($font) use ($rutaFuente) {
            $font->file($rutaFuente);
            $font->size(32);
            $font->color('#d980f9');
            $font->align('center');
            $font->valign('top');
        });

        $rutaTrasera = public_path('img-plantillas/territorio/reverso.png');
        $managerTrasera = new ImageManager(Driver::class);
        $plantillaTrasera = $managerTrasera->read($rutaTrasera);

        // datos qr
        $datosQR = config("app.url") . '/verificar/' . $miembro->uuid;

        $options = new QROptions();
        $options->version = 7;
        $options->outputType = QRCode::OUTPUT_IMAGE_PNG;
        $options->outputBase64 = false; 

        $qrDataUri = (new QRCode($options))->render($datosQR);

        $imagenQr = $managerTrasera->read($qrDataUri);
        $imagenQr->resize(185, 185);
        //  crear un lienzo blanco de la parte trasera
        $lienzoTrasero = $managerTrasera->create($plantillaTrasera->width(), $plantillaTrasera->height())->fill('fff');
        $lienzoTrasero->place($imagenQr, 'top-left', 235, 472);
        $lienzoTrasero->place($plantillaTrasera, 'top-left', 0, 0);
        $imagenTrasera = $lienzoTrasero;

        if ($format === 'front-image' || $format === 'front-download') {
            $imagenJpeg = $lienzoFrontal->toJpeg(100);
            $respuesta = response($imagenJpeg->toString())
                ->header('Content-Type', 'image/jpeg');

            if ($format === 'front-download') {
                $respuesta->header('Content-Disposition', 'attachment; filename="Frente_' . $miembro->nombres . ' ' . $miembro->apellidos . '.jpg"');
            }
            return $respuesta;
        }

        if ($format === 'back-image' || $format === 'back-download') {

            $respuesta = response($imagenTrasera->toJpeg(100)->toString())
                ->header('Content-Type', 'image/jpeg');

            if ($format === 'back-download') {
                $respuesta->header('Content-Disposition', 'attachment; filename="Reverso_' . $miembro->nombres . ' ' . $miembro->apellidos . '.jpg"');
            }
            return $respuesta;
        }

        // 8. GENERAR EL PDF (pasamos ambas imágenes)
        $pdf = Pdf::loadView('pdf.credencial-ih-member', [
            'imagenBase64' => $lienzoFrontal->toJpeg(100)->toDataUri(),
            'imagenTraseraBase64' => $imagenTrasera->toJpeg(100)->toDataUri()
        ]);

        $ancho = $lienzoFrontal->width();
        $alto = $lienzoFrontal->height();
        $pdf->setPaper([0, 0, $ancho, $alto]);

        // 9. RETORNAR EL PDF AL NAVEGADOR PARA VISUALIZAR (stream) O DESCARGAR (download)
        return $pdf->stream($miembro->nombres . ' ' . $miembro->apellidos . '.pdf');
    }
} // class

