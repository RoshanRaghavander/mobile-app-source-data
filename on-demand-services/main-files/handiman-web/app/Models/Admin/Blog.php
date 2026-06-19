<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'id'               => 'integer',
        'name'             => 'object',
        'tags'             => 'object',
        'details'          => 'object',
        'admin_id'          => 'integer',
        'category_blog_id'          => 'integer',
        'slug'          => 'string',
        'image'          => 'string',
        'status'          => 'integer',
    ];

    public function getEditDataAttribute() {

        $data = [
            'id'      => $this->id,
            'admin_id'      => $this->admin_id,
            'category_blog_id'      => $this->category_blog_id,
            'name'      => $this->name,
            'slug'      => $this->slug,
            'tags'      => $this->tags,
            'image'      => $this->image,
            'details'      => $this->details,
            'status'      => $this->status,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];

        return json_encode($data);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function category(){
        return $this->belongsTo(CategoryBlog::class, 'category_blog_id', 'id');
    }

    public function admin() {
        return $this->belongsTo(Admin::class);
    }

}
