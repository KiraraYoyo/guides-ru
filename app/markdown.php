<?php

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Node\Node;
use League\CommonMark\Node\StringContainerHelper;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

function markdown(string $body, array $media): string
{
    $environment = markdownEnvironment();
    $environment->addRenderer(Image::class, new MediaRenderer(array_column($media, 'format', 'id')), 10);

    return (new MarkdownConverter($environment))->convert($body)->getContent();
}

function mediaReferences(string $body): array
{
    $document = (new MarkdownParser(markdownEnvironment()))->parse($body);
    $walker = $document->walker();
    $ids = [];
    while ($event = $walker->next()) {
        $node = $event->getNode();
        if ($event->isEntering() && $node instanceof Image) {
            $walker->resumeAt($node, false);
            $id = markdownMediaId($node->getUrl());
            if ($id !== '') {
                $ids[$id] = true;
            }
        }
    }

    return array_keys($ids);
}

function markdownEnvironment(): Environment
{
    $environment = new Environment([
        'html_input' => 'escape', 'allow_unsafe_links' => false,
        'max_nesting_level' => 20, 'max_delimiters_per_line' => 200,
    ]);
    $environment->addExtension(new CommonMarkCoreExtension());
    $environment->addExtension(new GithubFlavoredMarkdownExtension());

    return $environment;
}

function markdownMediaId(string $url): string
{
    return preg_match('~^/\?page=media&id=([a-f0-9]{32})$~D', $url, $matches) ? $matches[1] : '';
}

class MediaRenderer implements NodeRendererInterface
{
    public function __construct(private array $formats)
    {
    }

    public function render(Node $node, ChildNodeRendererInterface $renderer): Stringable
    {
        Image::assertInstanceOf($node);
        $id = markdownMediaId($node->getUrl());
        $label = StringContainerHelper::getChildText($node);
        if (!isset($this->formats[$id])) {
            return new HtmlElement('span', [], e($label));
        }

        $src = url('media', ['id' => $id]);
        if ($this->formats[$id] === 'mp4') {
            return new HtmlElement('video', ['src' => $src, 'controls' => 'controls', 'preload' => 'metadata'], 'Видео');
        }

        return new HtmlElement('img', ['src' => $src, 'alt' => $label], '', true);
    }
}
