/* ---------------------------------
 * Componente global do modal
 * ---------------------------------
 * Componente modal para ser englobado
 * dentro do componente principal da
 * aplicação, permitindo o acesso das
 * propriedades em diferentes níveis
 * da hierarquia.
 *
 */

import { createContext } from "preact";
import { useState } from "preact/hooks";
import { Modal } from "@/layout/Modal/Modal";
import { CreateBoardLayout } from "@/layout/Modal/CreateBoardLayout";
import { EditTaskLayout } from "@/layout/Modal/EditTaskLayout";
import { EditCardLayout } from "@/layout/Modal/EditCardLayout";
import { CreateCardLayout } from "@/layout/Modal/CreateCardLayout";
import { EditBoardLayout } from "@/layout/Modal/EditBoardLayout";
import { CreateTaskLayout } from "@/layout/Modal/CreateTaskLayout";

// Context API - Modal
export const ModalContext = createContext();

// Provedor do Modal
export default function ModalProvider({ children }) {
  const [openModal, setOpenModal] = useState(false);
  const [modalStatus, setModalStatus] = useState(null);
  const [modalProps, setModalProps] = useState(null);

  const setModal = (openModal, modalStatus, props = null) => {
    setOpenModal(openModal);
    setModalStatus(modalStatus);
    setModalProps(props);
  };

  // Opções de abertura do modal (status)
  const layout = {
    CREATE_BOARD: <CreateBoardLayout />,
    CREATE_CARD: <CreateCardLayout {...modalProps} />,
    CREATE_TASK: <CreateTaskLayout {...modalProps} />,
    EDIT_BOARD: <EditBoardLayout {...modalProps}/>,
    EDIT_CARD: <EditCardLayout {...modalProps} />,
    EDIT_TASK: <EditTaskLayout {...modalProps} />
  };

  return (
    <ModalContext.Provider value={setModal}>
      {openModal && <Modal>{layout[modalStatus]}</Modal>}
      {children}
    </ModalContext.Provider>
  );
}
