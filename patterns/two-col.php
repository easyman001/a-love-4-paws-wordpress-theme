<?php
/**
 * Title: Two Column Layout
 * Slug: alove4paws/two-col
 * Description: Two-column layout wrapper. Drop any content into the left and right columns. Stacks to single column on mobile automatically.
 * Categories: alove4paws
 * Keywords: two column, layout, columns, side by side
 * Inserter: true
 */
?>
<!-- wp:html -->
<div class="l4p-two-col">

    <div>
        <!-- LEFT COLUMN — replace with your content or other pattern -->
        <p class="l4p-body-text">Left column content. You can nest any pattern inside — a checklist, steps list, prose text, or image.</p>
    </div>

    <div>
        <!-- RIGHT COLUMN — replace with your content or other pattern -->
        <p class="l4p-body-text">Right column content. Works with any combination of patterns.</p>
    </div>

</div>
<!-- /wp:html -->

<!--
    To change the column ratio, edit the class on the outer div:
    l4p-two-col            = equal 50/50
    l4p-two-col wide-left  = 60/40 (left wider — good for text + image)
    l4p-two-col wide-right = 40/60 (right wider)
    l4p-two-col reversed   = reverses order on desktop
-->
