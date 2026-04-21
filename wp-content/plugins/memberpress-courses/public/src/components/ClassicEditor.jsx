import { debounce } from '@wordpress/compose';
import { useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

export default function ClassicEditor({ id, content, onChange, height = 200 }) {
  const containerRef = useRef(null);
  const editorInitialized = useRef(false);
  const visibilityObserverRef = useRef(null);

  useEffect(() => {
    if (editorInitialized.current) return;

    const container = containerRef.current;
    if (!container) return;

    // Create WordPress editor wrapper structure
    container.innerHTML = `
      <div id="wp-${id}-wrap" class="wp-core-ui wp-editor-wrap tmce-active">
        <div id="wp-${id}-editor-tools" class="wp-editor-tools hide-if-no-js">
          <div id="wp-${id}-media-buttons" class="wp-media-buttons"></div>
          <div class="wp-editor-tabs">
            <button type="button" id="${id}-tmce" class="wp-switch-editor switch-tmce" data-wp-editor-id="${id}">
              ${__('Visual', 'memberpress-courses')}
            </button>
            <button type="button" id="${id}-html" class="wp-switch-editor switch-html" data-wp-editor-id="${id}">
              ${__('Text', 'memberpress-courses')}
            </button>
          </div>
        </div>
        <div id="wp-${id}-editor-container" class="wp-editor-container">
          <textarea class="wp-editor-area" rows="20" autocomplete="off" cols="40" name="${id}" id="${id}">${content || ''}</textarea>
        </div>
      </div>
    `;

    // Delay to ensure DOM is ready
    setTimeout(() => {
      if (typeof window.tinymce === 'undefined' || typeof wp.oldEditor === 'undefined') return;

      const { baseURL, suffix, settings } = window.wpEditorL10n.tinymce;

      // Override TinyMCE defaults
      window.tinymce.EditorManager.overrideDefaults({ base_url: baseURL, suffix });

      // Filter toolbar items
      const editorSettings = { ...settings };
      if (editorSettings.toolbar1) {
        editorSettings.toolbar1 = editorSettings.toolbar1
          .split(',')
          .filter(tool => !['wp_more', 'wp_add_media'].includes(tool))
          .join(',');
      }

      // Setup debounced onChange
      const debouncedOnChange = debounce(() => {
        const editor = window.tinymce.get(id);
        if (editor) onChange(editor.getContent());
      }, 250);

      // Initialize editor with WordPress API
      wp.oldEditor.initialize(id, {
        tinymce: {
          ...editorSettings,
          content_css: false,
          height: height,
          setup: (editor) => {
            editor.on('change input undo redo', debouncedOnChange);

            editor.on('init', () => {
              if (content) editor.setContent(content);

              if (editor.theme && editor.theme.resizeTo) editor.theme.resizeTo(null, height);

              // Chrome/Firefox fix: force compositor layer for iframe
              const iframe = editor.iframeElement;
              if (iframe) {
                iframe.style.display = 'block';
                iframe.style.visibility = 'visible';
                iframe.style.opacity = '1';

                const iframeDoc = iframe.contentDocument || iframe.contentWindow?.document;
                if (iframeDoc) {
                  if (iframeDoc.documentElement) iframeDoc.documentElement.style.visibility = 'visible';
                  if (iframeDoc.body) iframeDoc.body.style.visibility = 'visible';
                }

                requestAnimationFrame(() => {
                  iframe.getBoundingClientRect();
                  requestAnimationFrame(() => iframe.getBoundingClientRect());
                });

                // Observe visibility changes for tab switching or hidden containers
                if ('IntersectionObserver' in window) {
                  visibilityObserverRef.current = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                      if (entry.isIntersecting) {
                        const ed = window.tinymce.get(id);
                        if (ed && ed.iframeElement) ed.iframeElement.getBoundingClientRect();
                      }
                    });
                  }, { threshold: 0.1 });

                  visibilityObserverRef.current.observe(iframe);
                }
              }
            });
          },
        },
      });

      editorInitialized.current = true;
    }, 100);

    // Cleanup on unmount
    return () => {
      if (visibilityObserverRef.current) {
        visibilityObserverRef.current.disconnect();
        visibilityObserverRef.current = null;
      }

      if (window.tinymce && window.tinymce.get(id)) {
        wp.oldEditor.remove(id);
      }
    };
  }, []);

  // Update content when prop changes
  useEffect(() => {
    if (!editorInitialized.current) return;

    const editor = window.tinymce.get(id);
    if (editor) {
      const currentContent = editor.getContent();
      if (currentContent !== content && content !== undefined) editor.setContent(content || '');
    }
  }, [content, id]);

  return <div className="mpcs-classic-editor" ref={containerRef}></div>;
}
