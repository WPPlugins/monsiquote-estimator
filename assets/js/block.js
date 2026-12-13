(function (blocks, element, blockEditor, components) {
  var el = element.createElement;
  var InspectorControls = blockEditor.InspectorControls;
  var useBlockProps = blockEditor.useBlockProps;
  var PanelBody = components.PanelBody;
  var TextControl = components.TextControl;
  var RangeControl = components.RangeControl;
  var Placeholder = components.Placeholder;

  blocks.registerBlockType("monsiquote/estimator", {
    title: "MonsiQuote Estimator",
    description: "Embed your contractor price-range quote calculator from MonsiQuote.",
    icon: "calculator",
    category: "widgets",
    attributes: {
      url: { type: "string", default: "" },
      height: { type: "number", default: 720 },
      title: { type: "string", default: "Price range estimator" }
    },
    edit: function (props) {
      var attrs = props.attributes;
      var blockProps = useBlockProps();
      return el(
        "div",
        blockProps,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: "Estimator settings", initialOpen: true },
            el(TextControl, {
              label: "MonsiQuote embed URL",
              help: "Leave blank to use the default URL from Settings > MonsiQuote.",
              value: attrs.url,
              placeholder: "https://monsiquote.com/embed/v2/#...",
              onChange: function (val) {
                props.setAttributes({ url: val });
              }
            }),
            el(RangeControl, {
              label: "Initial height (px)",
              value: attrs.height,
              min: 360,
              max: 2400,
              step: 20,
              onChange: function (val) {
                props.setAttributes({ height: val });
              }
            }),
            el(TextControl, {
              label: "Accessible title",
              value: attrs.title,
              onChange: function (val) {
                props.setAttributes({ title: val });
              }
            })
          )
        ),
        el(
          Placeholder,
          {
            icon: "calculator",
            label: "MonsiQuote Estimator",
            instructions: attrs.url
              ? "Embedding: " + attrs.url
              : "Using your default embed URL from Settings > MonsiQuote. Paste a specific embed URL in the sidebar to override it."
          },
          el(TextControl, {
            label: "Embed URL (optional override)",
            value: attrs.url,
            placeholder: "https://monsiquote.com/embed/v2/#...",
            onChange: function (val) {
              props.setAttributes({ url: val });
            }
          })
        )
      );
    },
    save: function () {
      return null;
    }
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components);
