<?php

namespace App\Models;

use App\Models\MetaData;
use Domain\Interfaces\ContentInterface;
use Illuminate\Database\Eloquent\Model;
use Domain\Content as DomainContent;
use Domain\MetaData as DomainMetaData;

class Content extends Model
{
    public function metadata()
    {
        return $this->hasMany(MetaData::class);
    }

    public function toDomain(): DomainContent
    {
        $domainContent = app(ContentInterface::class);
        foreach ($this->metadata as $metaData) {
            $metaDataDomain = new DomainMetaData(
                $metaData->meta_name,
                $metaData->value,
                $metaData->id,
                $metaData->valueable_type === \App\Models\LongTextMetaData::class,
                $metaData->valueable_type === \App\Models\FileMetaData::class,
                $metaData->created_at?->format('Y-m-d H:i')
            );
            $domainContent->addMeta($metaDataDomain);
        }
        // $domainContent->makeMetaDatasAvailableAsProperty();
        return $domainContent;
    }

    public function toDomainWithIds(): DomainContent
    {
        $domainContent = $this->toDomain();
        $domainContent->setId($this->id);
        return $domainContent;
    }
}
