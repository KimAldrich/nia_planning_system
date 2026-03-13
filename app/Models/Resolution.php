<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'date_received',
        'date_of_resolution',
        'irrigators_association',
        'ia_president',
        'location',
        'remarks',
        'date_visited',
        'date_approved_report',
        'project_inclusion',
        'verification_of_funding',
        'ia_reso_pdf_path',
        'workflow_status',
        'rp_comments',
        'rp_permits_path',
        'rp_reviewed_at',
        'row_comments',
        'row_documents_path',
        'row_reviewed_at',
        'fs_btor_path',
        'fs_pir_path',
        'rp_report_comments',
        'programming_iow_path',
    ];
}