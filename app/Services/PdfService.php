<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\CertificateLayout;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class PdfService
{
    /**
     * PDF do certificado, com o layout definido no painel de administração.
     *
     * @param  bool  $download  true => o browser guarda o ficheiro; false => abre inline
     */
    public function certificate(Certificate $certificate, bool $download = false): Response
    {
        $layout = CertificateLayout::current();
        $mpdf = $this->makeMpdf($layout->orientation);
        $mpdf->SetTitle($layout->title.' '.$certificate->code);
        $mpdf->SetAuthor(config('brand.name'));
        $mpdf->SetSubject('Certificado de conclusão — '.$certificate->course->title);

        $html = view('pdf.certificate', [
            'certificate' => $certificate,
            'layout' => $layout,
            'logo' => $layout->show_logo ? $this->localPath($layout->logo) : null,
            'verifyUrl' => route('certificates.verify', $certificate->code),
        ])->render();

        $mpdf->WriteHTML($html);

        return $this->response($mpdf, 'certificado-'.$certificate->code.'.pdf', $download);
    }

    /**
     * Relatório genérico em tabela.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float>>  $rows
     * @param  array<string, string|int|float>  $summary
     */
    public function report(string $title, array $headers, array $rows, array $summary = []): Response
    {
        $mpdf = $this->makeMpdf('portrait');
        $mpdf->SetTitle($title);
        $mpdf->SetAuthor(config('brand.name'));
        $mpdf->SetHTMLFooter(
            '<div style="font-size:8pt;color:#777;border-top:1px solid #ddd;padding-top:4px;">'.
            e(config('brand.name')).' · '.e(config('brand.city')).' · Página {PAGENO} de {nbpg}</div>'
        );

        $html = view('pdf.report', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'summary' => $summary,
            'logo' => $this->localPath(config('brand.logos.color')),
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->render();

        $mpdf->WriteHTML($html);

        return $this->response($mpdf, 'relatorio-'.now()->format('Y-m-d').'.pdf');
    }

    private function makeMpdf(string $orientation): Mpdf
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        return new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => $orientation,
            'tempDir' => $tempDir,
            'default_font' => 'dejavusans',
            'fontDir' => array_merge($fontDirs, [public_path('assets/fonte')]),
            'fontdata' => array_merge($fontData, [
                'caviardreams' => [
                    'R' => 'CaviarDreams.ttf',
                    'B' => 'CaviarDreams_Bold.ttf',
                    'I' => 'CaviarDreams_Italic.ttf',
                    'BI' => 'CaviarDreams_BoldItalic.ttf',
                ],
            ]),
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 12,
            'margin_bottom' => 16,
            'margin_footer' => 8,
        ]);
    }

    private function response(Mpdf $mpdf, string $filename, bool $download = false): Response
    {
        $content = $mpdf->Output($filename, Destination::STRING_RETURN);
        $disposition = $download ? 'attachment' : 'inline';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition.'; filename="'.$filename.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    private function localPath(string $relative): string
    {
        return str_replace('\\', '/', public_path($relative));
    }
}
