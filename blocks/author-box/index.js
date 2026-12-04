import { registerBlockType } from "@wordpress/blocks";
import {
  InspectorControls,
  URLInput,
  useBlockProps,
} from "@wordpress/block-editor";
import ServerSideRender from "@wordpress/server-side-render";
import {
  Placeholder,
  SelectControl,
  PanelBody,
  TextControl,
  TextareaControl,
} from "@wordpress/components";
import metadata from "./block.json";

registerBlockType(metadata.name, {
  edit: ({ attributes, setAttributes }) => {
    const blockProps = useBlockProps();
    return (
      <>
        <InspectorControls>
          <PanelBody title="Auteur">
            <SelectControl
              label="Wie is de auteur?"
              value={attributes.authorType}
              options={[
                { label: "Gebruiker", value: "user" },
                { label: "Gast", value: "guest" },
              ]}
              onChange={(value) => setAttributes({ authorType: value })}
            />
            {attributes.authorType === "user" && (
              <>
                <SelectControl
                  label="Link naar"
                  value={attributes.userLink}
                  options={[
                    { label: "Alle berichten", value: "archive" },
                    { label: "Pagina, bericht of URL", value: "about" },
                  ]}
                  onChange={(value) => setAttributes({ userLink: value })}
                />
                {attributes.userLink === "about" && (
                  <URLInput
                    label="Zoek een pagina of bericht, of plak een URL"
                    value={attributes.aboutUrl}
                    onChange={(url) => setAttributes({ aboutUrl: url })}
                  />
                )}
              </>
            )}

            {attributes.authorType === "guest" && (
              <>
                <TextControl
                  label="Naam"
                  value={attributes.guestName}
                  onChange={(value) => setAttributes({ guestName: value })}
                />
                <TextControl
                  label="Voornaamwoorden"
                  value={attributes.guestPronouns}
                  onChange={(value) => setAttributes({ guestPronouns: value })}
                />
                <TextareaControl
                  label="Biografie"
                  value={attributes.guestBio}
                  onChange={(value) => setAttributes({ guestBio: value })}
                />
                <TextControl
                  label="Website (optioneel)"
                  type="url"
                  value={attributes.guestUrl}
                  onChange={(value) => setAttributes({ guestUrl: value })}
                />
              </>
            )}
            <TextControl
              label="Linktekst"
              help="Beschrijf waar de link heen gaat. Laat leeg voor een automatische tekst."
              value={attributes.linkText}
              onChange={(value) => setAttributes({ linkText: value })}
            />
          </PanelBody>
        </InspectorControls>

        <div {...blockProps}>
          <ServerSideRender
            block={metadata.name}
            attributes={attributes}
            EmptyResponsePlaceholder={() => (
              <Placeholder
                icon="admin-users"
                label={metadata.title}
                instructions="Toont de auteur van het bericht op de site."
              />
            )}
          />
        </div>
      </>
    );
  },
});
