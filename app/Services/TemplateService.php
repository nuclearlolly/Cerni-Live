<?php

namespace App\Services;

use App\Models\TemplateTag;
use DB;

class TemplateService extends Service {
    /*
    |--------------------------------------------------------------------------
    | Template Service
    |--------------------------------------------------------------------------
    |
    | Handles the creation and editing of template tags.
    |
    */

    /**********************************************************************************************

        TEMPLATE TAGS

    **********************************************************************************************/

    /**
     * Creates a template tag.
     *
     * @param mixed $data
     *
     * @return bool|string
     */
    public function createTemplate($data) {
        DB::beginTransaction();

        try {
            if (TemplateTag::where('name', $data['name'])->exists()) {
                throw new \Exception('This template name already exists.');
            }

            $tag = TemplateTag::create([
                'name' => $data['name'],
                'tag'  => $data['tag'],
            ]);

            return $this->commitReturn($tag);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Updates a template tag.
     *
     * @param mixed $template
     * @param mixed $data
     */
    public function updateTemplate($template, $data) {
        DB::beginTransaction();

        try {
            if (TemplateTag::where('name', $data['name'])->where('id', '!=', $template->id)->exists()) {
                throw new \Exception('This template name already exists.');
            }

            // Let the individual service parse anything it might need to
            if (method_exists($template->service, 'parseData')) {
                $data = $template->service->parseData($data);
            }

            // remove null values from all arrays as we do not want to save them
            $data['data'] = $this->walkRecursiveRemove($data['data'], function ($value) {
                return $value === null || $value === '';
            });

            $template->update($data);

            return $this->commitReturn($template);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Deletes a template tag.
     *
     * @param mixed $template
     *
     * @return bool
     */
    public function deleteTemplate($template) {
        DB::beginTransaction();

        try {
            $template->delete();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    private function walkRecursiveRemove(array $array, callable $callback) {
        foreach ($array as $k => $v) {
            if (is_array($v)) {
                $array[$k] = $this->walkRecursiveRemove($v, $callback);
            } else {
                if ($callback($v, $k)) {
                    unset($array[$k]);
                }
            }
        }

        return $array;
    }
}
