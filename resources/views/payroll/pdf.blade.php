<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de Paie - {{ $payslip->periode }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { width: 100%; border-bottom: 2px solid #1e1b4b; padding-bottom: 10px; margin-bottom: 15px; }
        .title { font-size: 16px; font-weight: bold; color: #1e1b4b; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; margin-bottom: 15px; }
        table.grid { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.grid th { background: #1e1b4b; color: #fff; padding: 7px; text-align: left; font-size: 10px; }
        table.grid td { border: 1px solid #cbd5e1; padding: 7px; }
        .text-right { text-align: right; }
        .net-box { margin-top: 20px; width: 45%; float: right; background: #ecfdf5; border: 2px solid #059669; padding: 12px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 5px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="title">{{ $payslip->company->raison_sociale }}</div>
                <div>NCC : <strong>{{ $payslip->company->ncc }}</strong> | N° Employeur CNPS : <strong>{{ $payslip->company->numero_cnps ?? 'Non renseigné' }}</strong></div>
                <div>{{ $payslip->company->adresse }} - {{ $payslip->company->ville }}</div>
            </td>
            <td class="text-right">
                <div style="font-size: 15px; font-weight: bold; color: #1e1b4b;">BULLETIN DE PAIE</div>
                <div>Période : <strong>{{ $payslip->periode }}</strong></div>
                <div>Édité le : {{ now()->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="box">
        <table style="width: 100%;">
            <tr>
                <td>
                    <strong>Salarié :</strong> {{ $payslip->employee->nom_complet }}<br>
                    <strong>Matricule :</strong> {{ $payslip->employee->matricule }}<br>
                    <strong>Emploi / Poste :</strong> {{ $payslip->employee->poste }}
                </td>
                <td>
                    <strong>N° CNPS Salarié :</strong> {{ $payslip->employee->numero_cnps ?? '—' }}<br>
                    <strong>Contrat :</strong> {{ $payslip->employee->type_contrat }}<br>
                    <strong>Parts Fiscales (RICF) :</strong> {{ $payslip->employee->parts_fiscales }}
                </td>
            </tr>
        </table>
    </div>

    <table class="grid">
        <thead>
            <tr>
                <th>Rubriques de Paie</th>
                <th class="text-right">Base / Taux</th>
                <th class="text-right">Gains (FCFA)</th>
                <th class="text-right">Retenues (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Salaire de base</td>
                <td class="text-right">Mensuel</td>
                <td class="text-right">{{ number_format($payslip->employee->salaire_base, 0, ',', ' ') }}</td>
                <td class="text-right">—</td>
            </tr>
            @if($payslip->employee->sursalaire > 0)
                <tr>
                    <td>Sursalaire</td>
                    <td class="text-right">—</td>
                    <td class="text-right">{{ number_format($payslip->employee->sursalaire, 0, ',', ' ') }}</td>
                    <td class="text-right">—</td>
                </tr>
            @endif
            <tr style="background: #f1f5f9; font-weight: bold;">
                <td colspan="2">TOTAL BRUT IMPOSABLE</td>
                <td class="text-right">{{ number_format($payslip->salaire_brut_imposable, 0, ',', ' ') }}</td>
                <td class="text-right">—</td>
            </tr>
            <tr>
                <td>Cotisation CNPS Retraite (Part Salariale)</td>
                <td class="text-right">6,30 %</td>
                <td class="text-right">—</td>
                <td class="text-right">{{ number_format($payslip->cnps_salarie, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Impôt sur les Traitements et Salaires (ITS)</td>
                <td class="text-right">Barème DGI</td>
                <td class="text-right">—</td>
                <td class="text-right">{{ number_format($payslip->its_retenu, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Indemnité de transport (Exonérée d'impôt)</td>
                <td class="text-right">Forfait CI</td>
                <td class="text-right">{{ number_format($payslip->prime_transport, 0, ',', ' ') }}</td>
                <td class="text-right">—</td>
            </tr>
            <tr style="background: #f8fafc; font-size: 10px; color: #475569;">
                <td colspan="2"><em>Information Charges Patronales (CNPS Employeur + FDFP 1,2%)</em></td>
                <td colspan="2" class="text-right"><em>{{ number_format($payslip->cnps_patronal + $payslip->fdfp_patronal, 0, ',', ' ') }} FCFA</em></td>
            </tr>
        </tbody>
    </table>

    <div class="net-box">
        <div style="font-size: 11px; color: #065f46; font-weight: bold;">NET À PAYER AU SALARIÉ :</div>
        <div style="font-size: 17px; font-weight: bold; color: #047857; margin-top: 4px;">
            {{ number_format($payslip->net_a_payer, 0, ',', ' ') }} FCFA
        </div>
    </div>

    <div style="clear: both; margin-top: 90px; width: 100%;">
        <table style="width: 100%;">
            <tr>
                <td><strong>Signature de l'Employeur</strong></td>
                <td class="text-right"><strong>Signature du Salarié</strong></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Document généré via <strong>IvoGestion</strong> — Solution éditée par <strong>WILENI & CO TECHNOLOGIE</strong> (Côte d'Ivoire)
    </div>
</body>
</html>
