<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleRedirect extends Model
{
	protected $primaryKey = 'id_article_redirect';

	protected $fillable = [
		'old_slug',
		'article_id',
	];

	public function article()
	{
		return $this->belongsTo(Article::class, 'article_id', 'id_article');
	}
}
