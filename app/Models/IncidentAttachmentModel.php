<?php

namespace App\Models;

use CodeIgniter\Model;

class IncidentAttachmentModel extends Model
{
    protected $table = 'incident_attachments';
    protected $primaryKey = 'attachment_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['incident_id', 'uploaded_by', 'original_name', 'stored_name', 'file_path', 'mime_type', 'file_size', 'uploaded_on'];
}
