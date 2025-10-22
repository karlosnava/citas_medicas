<?php

namespace App\View\Composers;

use App\Services\Sidebar\ItemGroup;
use App\Services\Sidebar\ItemHeader;
use App\Services\Sidebar\ItemLink;
use Illuminate\View\View;

class SidebarComposer
{
    public function compose(View $view)
    {
        $items = collect(config('sidebar'))
            ->map(function ($item) {
                 return $this->parseItem($item);
            });

        $items = $items->filter(function ($item) {
            return $item->authorize();
        });

        $view->with('sidebarItems', $items);
    }

    public function parseItem($item) {
        switch ($item['type']) {
            case 'header':
                return new ItemHeader(
                    title: $item['title'],
                    can: $item['can'] ?? []
                );
                break;
            
            case 'link':
                return new ItemLink(
                    title: $item['title'],
                    icon: $item['icon'] ?? 'fa-regular fa-circle',
                    href: $item['href'] ? route($item['href']) : '#',
                    active: $item['active'] ? request()->routeIs($item['href']) : false,
                    can: $item['can'] ?? []
                );
                break; 
            
            case 'group':
                $group = new ItemGroup(
                    title: $item['title'],
                    icon: $item['icon'] ?? 'fa-regular fa-circle',
                    active: $item['active'] ? request()->routeIs($item['href']) : false,
                );

                foreach ($item['items'] as $subItem) {
                    $group->add($this->parseItem($subItem));
                }

                break;

            default:
                throw new \InvalidArgumentException("Item desconcocido");
                break;
        }
    }
}