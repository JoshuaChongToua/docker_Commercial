import { TestBed } from '@angular/core/testing';

import { EditInfosClientService } from './edit-infos-client.service';

describe('EditInfosClientService', () => {
  let service: EditInfosClientService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(EditInfosClientService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
