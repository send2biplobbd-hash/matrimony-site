@props(['name', 'tone' => 0, 'size' => 'md', 'class' => ''])

<span {{ $attributes->merge(['class' => 'avatar avatar--'.$size.' tone-'.$tone.' '.$class]) }} aria-hidden="true">{{ mb_substr($name, 0, 1) }}</span>
