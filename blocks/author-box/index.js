import { registerBlockType } from "@wordpress/blocks";
import { useBlockProps } from "@wordpress/block-editor";
import ServerSideRender from "@wordpress/server-side-render";
import { Placeholder } from "@wordpress/components";
import metadata from "./block.json";

registerBlockType(metadata.name, {
  edit: () => {
    const blockProps = useBlockProps();
    return (
      <div {...blockProps}>
        <ServerSideRender
          block={metadata.name}
          EmptyResponsePlaceholder={() => <p>Toont de auteur van het bericht op de site.</p>}
        />
      </div>
    );
  },
});